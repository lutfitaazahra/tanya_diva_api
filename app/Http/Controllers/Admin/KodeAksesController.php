<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KodeAksesController extends Controller
{
    private const JENIS = [
        'staf' => 'STF',
        'anggota' => 'ANG',
        'pimpinan' => 'PMP',
    ];

    public function index()
    {
        $kode = DB::table('kode_akses')
            ->orderByRaw('dipakai_pada IS NOT NULL')
            ->orderByDesc('id')
            ->paginate(20);

        $ringkasan = [
            'total' => DB::table('kode_akses')->count(),
            'bebas' => DB::table('kode_akses')->whereNull('dipakai_pada')->count(),
        ];

        return view('admin.kode-akses.index', [
            'kode' => $kode,
            'ringkasan' => $ringkasan,
            'jenisList' => array_keys(self::JENIS),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:staf,anggota,pimpinan'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $awalan = self::JENIS[$data['jenis']];
        $baris = [];

        for ($i = 0; $i < $data['jumlah']; $i++) {
            do {
                $kode = $awalan . '-' . strtoupper(Str::random(6));
            } while (
                DB::table('kode_akses')->where('kode', $kode)->exists()
                || in_array($kode, array_column($baris, 'kode'), true)
            );

            $baris[] = [
                'kode' => $kode,
                'jenis' => $data['jenis'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('kode_akses')->insert($baris);

        return redirect()->route('admin.kode-akses.index')
            ->with('sukses', "{$data['jumlah']} kode akses {$data['jenis']} berhasil dibuat.");
    }

    public function destroy(int $id)
    {
        $kode = DB::table('kode_akses')->where('id', $id)->first();

        abort_if(! $kode, 404);

        if ($kode->dipakai_pada !== null || $kode->user_id !== null) {
            return redirect()->route('admin.kode-akses.index')
                ->with('galat', 'Kode yang sudah dipakai tidak bisa dihapus.');
        }

        DB::table('kode_akses')->where('id', $id)->delete();

        return redirect()->route('admin.kode-akses.index')
            ->with('sukses', 'Kode akses berhasil dihapus.');
    }
}