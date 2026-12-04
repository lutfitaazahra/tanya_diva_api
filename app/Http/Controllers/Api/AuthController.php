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
    // Isian form dibedakan per jenis pengguna: staf, anggota, pimpinan
    public function register(Request $request)
    {
        $jenis = $request->input('jenis_pengguna');

        // Aturan yang sama untuk semua jenis pengguna
        $rules = [
            'kode_akses'     => 'required|string|max:20',
            'jenis_pengguna' => 'required|in:staf,anggota,pimpinan',
            'nama'           => 'required|string|max:150',
            // Email biasa/pribadi (tidak dibatasi domain kedinasan)
            'email'          => 'required|email|max:150|unique:anggotas,email|unique:anggotas,username',
            'password'       => 'required|string|min:8',
            'setuju'         => 'accepted',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        // Aturan tambahan sesuai jenis pengguna
        if ($jenis === 'staf') {
            $rules['bagian'] = 'required|string|max:100';
        } elseif ($jenis === 'anggota') {
            $rules['fraksi_id'] = 'required|exists:fraksis,id';
            $rules['komisi_id'] = 'required|exists:komisis,id';
            $rules['dapil_id']  = 'required|exists:dapils,id';
        } elseif ($jenis === 'pimpinan') {
            $rules['jabatan']   = 'required|in:Wakil Ketua,Ketua';
            $rules['fraksi_id'] = 'required|exists:fraksis,id';
            $rules['dapil_id']  = 'required|exists:dapils,id';
        }

        $request->validate($rules, [
            'kode_akses.required'     => 'Kode akses wajib diisi.',
            'jenis_pengguna.required' => 'Pilih jenis pengguna.',
            'jenis_pengguna.in'       => 'Jenis pengguna tidak valid.',
            'nama.required'           => 'Nama lengkap wajib diisi.',
            'bagian.required'         => 'Bagian/bidang wajib diisi.',
            'jabatan.required'        => 'Jabatan wajib dipilih.',
            'jabatan.in'              => 'Jabatan tidak valid.',
            'fraksi_id.required'      => 'Fraksi wajib dipilih.',
            'fraksi_id.exists'        => 'Fraksi tidak valid.',
            'komisi_id.required'      => 'Komisi wajib dipilih.',
            'komisi_id.exists'        => 'Komisi tidak valid.',
            'dapil_id.required'       => 'Dapil wajib dipilih.',
            'dapil_id.exists'         => 'Dapil tidak valid.',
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

        $email     = strtolower(trim($request->email));
        $kodeInput = strtoupper(trim($request->kode_akses));

        // Semua dalam satu transaksi: kalau ada yang gagal, kode tidak ikut terkunci
        return DB::transaction(function () use ($request, $email, $kodeInput, $jenis) {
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

            // BARU: jenis kode harus sama dengan jenis pengguna yang dipilih di form
            if ($kode->jenis !== $jenis) {
                return response()->json(
                    ['message' => 'Kode akses ini bukan untuk jenis pengguna yang dipilih.'],
                    422
                );
            }

            // Foto opsional; disimpan sama seperti ProfilController::uploadFoto
            // (disimpan setelah kode lolos cek, supaya tidak ada file nyasar)
            $pathFoto = null;
            if ($request->hasFile('foto')) {
                $pathFoto = $request->file('foto')->store('foto-profil', 'public');
            }

            // Data dasar: sama untuk semua jenis pengguna
            // Role dan status ditentukan server, bukan dari input pengguna
            $data = [
                'nama'           => trim($request->nama),
                'username'       => $email,
                'email'          => $email,
                'password'       => $request->password,
                'jenis_pengguna' => $jenis,
                'foto'           => $pathFoto,
                'role'           => 'anggota',
                'status'         => 'aktif',
                // Default kosong, diisi sesuai jenis di bawah
                'jabatan'        => null,
                'bagian'         => null,
                'fraksi_id'      => null,
                'komisi_id'      => null,
                'dapil_id'       => null,
            ];

            // Isian dibedakan per jenis pengguna
            if ($jenis === 'staf') {
                $data['jabatan'] = 'Staf Sekretariat';
                $data['bagian']  = trim($request->bagian);
            } elseif ($jenis === 'anggota') {
                $data['jabatan']   = 'Anggota';
                $data['fraksi_id'] = $request->fraksi_id;
                $data['komisi_id'] = $request->komisi_id;
                $data['dapil_id']  = $request->dapil_id;
            } elseif ($jenis === 'pimpinan') {
                $data['jabatan']   = $request->jabatan; // Ketua / Wakil Ketua
                $data['fraksi_id'] = $request->fraksi_id;
                $data['dapil_id']  = $request->dapil_id;
            }

            $anggota = Anggota::create($data);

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
            'bagian' => $a->bagian,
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