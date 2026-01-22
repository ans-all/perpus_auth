<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar buku.
     */
    public function index()
    {
        if(!session('is_login')){
            return redirect('/login')->with('error', 'Silakan login dulu!');
        }
        // Menggunakan orderBy agar data terbaru muncul di atas
        $buku = Buku::orderBy('id', 'desc')->get();
        return view('buku.index', compact('buku'));
    }

    /**
     * Menyimpan buku baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'        => 'required|min:3', // Gunakan titik dua (:)
            'pengarang'    => 'required|min:3',
            'tahun_terbit' => 'required|numeric'
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit (mengirim data buku yang dipilih ke view).
     */
    public function edit(string $id)
    {
        $buku = Buku::orderBy('id', 'desc')->get();
        $bukuDetail = Buku::findOrFail($id);

        return view('buku.index', compact('buku', 'bukuDetail'));
    }

    /**
     * Memperbarui data buku di database.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul'        => 'required|min:3', // Perbaikan typo min3 -> min:3
            'pengarang'    => 'required|min:3',
            'tahun_terbit' => 'required|numeric' // Perbaikan: sebelumnya Anda menulis 'judul' dua kali
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($validated);

        // Perbaikan typo 'succes' menjadi 'success' agar alert di view muncul
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui');
    }

    /**
     * Menghapus buku dari database.
     */
    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}
