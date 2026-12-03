<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Dapil;
use App\Models\Fraksi;
use App\Models\KodeAkses;
use App\Models\Komisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Pilihan dropdown untuk form pendaftaran (tanpa login)
    public function opsi()
    {
        return response()->json([
            'fraksi' => Fraksi::orderBy('nama')->get(['id', 'nama']),
            'dapil'  => Dapil::orderBy('nama')->get(['id', 'nama']),
            'komisi' => Komisi::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    // Pendaftaran mandiri dengan kode akses sekali pakai (1 kode = 1 pegawai)
    public function register(Request $request)
    {
        $request->validate([
            'kode_akses'     => 'required|string|max:20',
            'jenis_pengguna' => 'required|in:anggota,staf',
            'nama'           => 'required|string|max:150',
            'jabatan'        => 'nullable|in:Anggota,Wakil Ketua,Ketua',
            'fraksi_id'      => 'nullable|exists:fraksis,id',
            'komisi_id'      => 'nullable|exists:komisis,id',
            'dapil_id'       => 'nullable|exists:dapils,id',
            'email'          => 'required|email|max:150|unique:anggotas,email|unique:anggotas,username',
            'password'       => 'required|string|min:8',
            'setuju'         => 'accepted',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'kode_akses.required'     => 'Kode akses wajib diisi.',
            'jenis_pengguna.required' => 'Pilih jenis pengguna.',
            'nama.required'           => 'Nama lengkap wajib diisi.',
            'jabatan.in'              => 'Jabatan tidak valid.',
            'email.required'          => 'Email wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'email.unique'            => 'Email sudah terdaftar.',
            'password.required'       => 'Kata sandi wajib diisi.',
            'password.min'            => 'Kata sandi minimal 8 karakter.',
            'setuju.accepted'         => 'Pernyataan harus dicentang.',
            'foto.image'              => 'File harus berupa gambar.',
            'foto.mimes'              => 'Foto harus JPG atau PNG.',
            'foto.max'                => 'Ukuran foto maksimal 2 MB.',
        ]);

        $email    = strtolower(trim($request->email));
        $staf     = $request->jenis_pengguna === 'staf';
        $kodeInput = strtoupper(trim($request->kode_akses));

        // Semua dalam satu transaksi: kalau ada yang gagal, kode tidak ikut terkunci
        return DB::transaction(function () use ($request, $email, $staf, $kodeInput) {
            // lockForUpdate mencegah 2 orang memakai kode yang sama bersamaan
            $kode = KodeAkses::where('kode', $kodeInput)
                ->lockForUpdate()
                ->first();

            if (!$kode) {
                return response()->json(
                    ['message' => 'Kode akses tidak valid.'],
                    422
                );
            }

            if ($kode->user_id) {
                return response()->json(
                    ['message' => 'Kode akses sudah digunakan.'],
                    422
                );
            }

            // Foto opsional; disimpan sama seperti ProfilController::uploadFoto
            // (disimpan setelah kode lolos cek, supaya tidak ada file nyasar)
            $pathFoto = null;
            if ($request->hasFile('foto')) {
                $pathFoto = $request->file('foto')->store('foto-profil', 'public');
            }

            // Role dan status ditentukan server, bukan dari input pengguna
            $anggota = Anggota::create([
                'nama'           => trim($request->nama),
                'username'       => $email,
                'email'          => $email,
                'password'       => $request->password,
                'jabatan'        => $staf ? 'Staf Sekretariat' : ($request->jabatan ?: 'Anggota'),
                'jenis_pengguna' => $request->jenis_pengguna,
                'fraksi_id'      => $request->fraksi_id,
                'komisi_id'      => $request->komisi_id,
                'dapil_id'       => $request->dapil_id,
                'foto'           => $pathFoto,
                'role'           => 'anggota',
                'status'         => 'aktif',
            ]);

            // Kunci kode: terpakai oleh akun ini
            $kode->update([
                'user_id'      => $anggota->id,
                'dipakai_pada' => now(),
            ]);

            return response()->json([
                'message' => 'Pendaftaran berhasil. Silakan masuk dengan akun Anda.',
            ], 201);
        });
    }

    // Aktivasi dengan kode aktivasi (cara lama, tidak dipakai lagi di aplikasi)
    public function aktivasi(Request $request)
    {
        $request->validate([
            'kode_aktivasi' => 'required|string',
            'username' => 'required|string|min:4|max:30|alpha_dash|unique:anggotas,username',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'kode_aktivasi.required' => 'Kode aktivasi wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.max' => 'Username maksimal 30 karakter.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'username.unique' => 'Username sudah dipakai.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $kode = strtoupper(trim($request->kode_aktivasi));

        $anggota = Anggota::where('kode_aktivasi', $kode)
            ->whereNull('password')
            ->first();

        if (!$anggota) {
            return response()->json(
                ['message' => 'Kode aktivasi tidak valid atau sudah dipakai.'],
                422
            );
        }

        $anggota->username = $request->username;
        $anggota->password = $request->password;
        $anggota->kode_aktivasi = null;
        $anggota->status = 'aktif';
        $anggota->save();

        $anggota->load(['fraksi', 'dapil', 'komisi']);
        $token = $anggota->createToken('tanya-diva')->plainTextToken;

        return response()->json([
            'token' => $token,
            'data' => $this->format($anggota),
        ], 201);
    }

    // Login: field "username" boleh berisi username atau email
    // (akun lama yang sudah punya nomor anggota tetap bisa masuk dengan nomornya)
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $kunci = trim($request->username);

        $anggota = Anggota::with(['fraksi', 'dapil', 'komisi'])
            ->where(function ($q) use ($kunci) {
                $q->whereRaw('lower(username) = ?', [strtolower($kunci)])
                  ->orWhereRaw('lower(email) = ?', [strtolower($kunci)])
                  ->orWhere('nomor_anggota', $kunci);
            })
            ->first();

        if (!$anggota || !$anggota->password
            || !Hash::check($request->password, $anggota->password)) {
            return response()->json(
                ['message' => 'Email atau kata sandi salah.'],
                401
            );
        }

        // Status dicek setelah password benar, supaya tidak bocor ke orang lain
        $status = $anggota->status ?? 'aktif';

        if ($status === 'menunggu') {
            return response()->json(
                ['message' => 'Akun belum aktif. Hubungi Sekretariat DPRD.'],
                403
            );
        }

        if ($status === 'ditolak') {
            return response()->json(
                ['message' => 'Akun tidak dapat digunakan. Hubungi Sekretariat DPRD.'],
                403
            );
        }

        $anggota->tokens()->delete();
        $token = $anggota->createToken('tanya-diva')->plainTextToken;

        return response()->json([
            'token' => $token,
            'data' => $this->format($anggota),
        ]);
    }

    public function me(Request $request)
    {
        $anggota = $request->user()->load(['fraksi', 'dapil', 'komisi']);

        return response()->json(['data' => $this->format($anggota)]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }

    private function format(Anggota $a): array
    {
        return [
            'id' => $a->id,
            'nama' => $a->nama,
            'username' => $a->username,
            'email' => $a->email,
            'nomor_anggota' => $a->nomor_anggota,
            'jabatan' => $a->jabatan,
            'jenis_pengguna' => $a->jenis_pengguna,
            'fraksi' => $a->fraksi->nama ?? '-',
            'dapil' => $a->dapil->nama ?? '-',
            'komisi' => $a->komisi->nama ?? '-',
            'fraksi_id' => $a->fraksi_id,
            'dapil_id' => $a->dapil_id,
            'komisi_id' => $a->komisi_id,
            'foto_url' => $a->foto ? asset('storage/' . $a->foto) : null,
            'role' => $a->role ?? 'anggota',
            'status' => $a->status ?? 'aktif',
        ];
    }
}