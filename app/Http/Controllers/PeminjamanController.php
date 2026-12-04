<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::latest()->get();

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'judul_buku' => 'required|string|max:255',
            'tanggal_pinjam' => 'required|date',
            'lama_pinjam' => 'required|integer|min:1',
        ]);

        $tanggalPinjam = Carbon::parse($validated['tanggal_pinjam']);
        $lamaPinjam = (int) $validated['lama_pinjam'];
        $tanggalJatuhTempo = $tanggalPinjam->copy()->addDays($lamaPinjam)->toDateString();

        Peminjaman::create([
            'nama_peminjam' => $validated['nama_peminjam'],
            'judul_buku' => $validated['judul_buku'],
            'tanggal_pinjam' => $tanggalPinjam->toDateString(),
            'lama_pinjam' => $lamaPinjam,
            'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil disimpan.');
    }
}
