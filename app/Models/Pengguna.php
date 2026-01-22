<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
     // Nama tabel
    protected $table = 'pengguna';
    // Kolom yang bisa diisi
    protected $fillable = ['nama', 'sandi'];
}
