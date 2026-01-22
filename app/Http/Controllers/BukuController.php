<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        if(!session('is_login')){
            return redirect('/login')->with('error', 'Silakan login dulu!');
        }
        
        $buku = Buku::orderBy('id', 'desc')->get();
        return view('buku.index', compact('buku'));
    }

    public function store(Request $request)
    {
        // Validasi dengan pesan error dalam bahasa Indonesia
        $validated = $request->validate([
            'judul'        => 'required|min:3',
            'pengarang'    => 'required|min:3',
            'tahun_terbit' => 'required|numeric|min:1000|max:' . date('Y')
        ], [
            // Pesan error kustom dalam bahasa Indonesia
            'judul.required' => 'Judul buku wajib diisi.',
            'judul.min' => 'Judul buku minimal harus 3 karakter.',
            'pengarang.required' => 'Nama pengarang wajib diisi.',
            'pengarang.min' => 'Nama pengarang minimal harus 3 karakter.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.numeric' => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min' => 'Tahun terbit tidak boleh kurang dari 1000.',
            'tahun_terbit.max' => 'Tahun terbit tidak boleh lebih dari tahun sekarang (' . date('Y') . ').'
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $buku = Buku::orderBy('id', 'desc')->get();
        $bukuDetail = Buku::findOrFail($id);

        return view('buku.index', compact('buku', 'bukuDetail'));
    }

    public function update(Request $request, $id)
    {
        // Validasi dengan pesan error dalam bahasa Indonesia
        $validated = $request->validate([
            'judul'        => 'required|min:3',
            'pengarang'    => 'required|min:3',
            'tahun_terbit' => 'required|numeric|min:1000|max:' . date('Y')
        ], [
            // Pesan error kustom dalam bahasa Indonesia
            'judul.required' => 'Judul buku wajib diisi.',
            'judul.min' => 'Judul buku minimal harus 3 karakter.',
            'pengarang.required' => 'Nama pengarang wajib diisi.',
            'pengarang.min' => 'Nama pengarang minimal harus 3 karakter.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.numeric' => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min' => 'Tahun terbit tidak boleh kurang dari 1000.',
            'tahun_terbit.max' => 'Tahun terbit tidak boleh lebih dari tahun sekarang (' . date('Y') . ').'
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}