<?php
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',function(){
    if (session('is_login')){
        return redirect('/beranda');
    }
    // Jika belum login, redirect ke halaman login
    return redirect('/login');
});

Route::get('/beranda', [BerandaController::class,'index']);



// Proses login
Route::post('/login', function () {
    // Ambil data dari form
    $nama = request('nama');
    $sandi = request('sandi');
    
    // Cek di database
    $pengguna = \App\Models\Pengguna::where('nama', $nama)->first();
    
    if ($pengguna && $pengguna->sandi == $sandi) {
        // Simpan status login di session
        session(['is_login' => true]);
        session(['nama' => $nama]);
        return redirect('/');
    } else {
        // Login gagal
        return redirect('/login')->with('error', 'Nama atau sandi salah!');
    }
});

//control login
Route::get('/login', [LoginController::class,'index']);

//control buku
Route::get('/buku', [BukuController::class,'index'])->name('buku.index');

Route::post('/buku', [BukuController::class,'store'])->name('buku.store');
Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku/{id}/update', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/{id}/destroy', [BukuController::class, 'destroy'])->name('buku.delete');


// logout
Route::get('/logout', function () {
    // Hapus session login
    session()->forget('is_login');
    session()->forget('nama');
    
    // Redirect ke halaman login
    return redirect('/beranda');
});
