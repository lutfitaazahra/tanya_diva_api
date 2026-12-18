<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use Illuminate\Http\Request;

class InformasiController extends Controller
{
    /**
     * Kategori yang tidak dikirim ke aplikasi kalau tidak diminta eksplisit.
     * Panduan dan FAQ dikelola lewat web admin, tapi tidak untuk Beranda.
     */
    private const KATEGORI_DISEMBUNYIKAN = ['panduan', 'faq'];

    public function index(Request $request)
    {
        $query = Informasi::query()->orderByDesc('tanggal');

        if ($request->filled('kategori')) {
            // Diminta eksplisit, misalnya /api/informasi?kategori=faq
            $query->where('kategori', $request->kategori);
        } else {
            // Default (dipakai Beranda): tanpa panduan dan faq
            $query->whereNotIn('kategori', self::KATEGORI_DISEMBUNYIKAN);
        }

        return response()->json(['data' => $query->get()]);
    }

    public function show($id)
    {
        return response()->json(['data' => Informasi::findOrFail($id)]);
    }
}