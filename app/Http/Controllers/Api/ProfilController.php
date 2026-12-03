<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'nama'      => 'required|string|max:150',
            'email'     => [
                'required', 'email', 'max:150',
                Rule::unique('anggotas', 'email')->ignore($user->id),
                Rule::unique('anggotas', 'username')->ignore($user->id),
            ],
            'jabatan'   => 'nullable|in:Anggota,Wakil Ketua,Ketua',
            'fraksi_id' => 'nullable|exists:fraksis,id',
            'komisi_id' => 'nullable|exists:komisis,id',
            'dapil_id'  => 'nullable|exists:dapils,id',
            'password'  => 'nullable|string|min:8',
        ], [
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah dipakai akun lain.',
            'jabatan.in'     => 'Jabatan tidak valid.',
            'password.min'   => 'Kata sandi minimal 8 karakter.',
        ]);

        $email = strtolower(trim($data['email']));

        // Kalau username sama dengan email lama, ikut diganti
        if (strtolower((string) $user->username) === strtolower((string) $user->email)) {
            $user->username = $email;
        }

        $user->nama      = trim($data['nama']);
        $user->email     = $email;
        $user->fraksi_id = $data['fraksi_id'] ?? null;
        $user->komisi_id = $data['komisi_id'] ?? null;
        $user->dapil_id  = $data['dapil_id'] ?? null;

        // Staf jabatannya tetap
        if ($user->jenis_pengguna !== 'staf' && !empty($data['jabatan'])) {
            $user->jabatan = $data['jabatan'];
        }

        // Password otomatis di-hash oleh model, jangan di-hash lagi
        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return $this->balas($user, 'Profil berhasil diperbarui.');
    }

    public function uploadFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'foto.required' => 'Pilih foto dulu.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Foto harus JPG atau PNG.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->foto = $request->file('foto')->store('foto-profil', 'public');
        $user->save();

        return $this->balas($user, 'Foto profil diperbarui.');
    }

    public function hapusFoto(Request $request)
    {
        $user = $request->user();

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
            $user->foto = null;
            $user->save();
        }

        return $this->balas($user, 'Foto profil dihapus.');
    }

    private function balas(Anggota $user, string $pesan)
    {
        $user->load(['fraksi', 'dapil', 'komisi']);

        return response()->json([
            'message' => $pesan,
            'data'    => $this->format($user),
        ]);
    }

    private function format(Anggota $a): array
    {
        return [
            'id'             => $a->id,
            'nama'           => $a->nama,
            'username'       => $a->username,
            'email'          => $a->email,
            'nomor_anggota'  => $a->nomor_anggota,
            'jabatan'        => $a->jabatan,
            'jenis_pengguna' => $a->jenis_pengguna,
            'fraksi'         => $a->fraksi->nama ?? '-',
            'dapil'          => $a->dapil->nama ?? '-',
            'komisi'         => $a->komisi->nama ?? '-',
            'fraksi_id'      => $a->fraksi_id,
            'dapil_id'       => $a->dapil_id,
            'komisi_id'      => $a->komisi_id,
            'foto_url'       => $a->foto ? asset('storage/' . $a->foto) : null,
            'role'           => $a->role ?? 'anggota',
            'status'         => $a->status ?? 'aktif',
        ];
    }
}