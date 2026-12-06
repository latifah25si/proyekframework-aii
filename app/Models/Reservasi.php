<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    // Menentukan nama tabel 
    protected $table = 'reservasi';

    // Daftar kolom yang diizinkan untuk disimpan/diubah lewat form input
    protected $fillable = [
        'kode_booking',
        'nama_pemilik',
        'no_hp',
        'nama_hewan',
        'jenis_hewan',
        'jenis_layanan',
        'keluhan',
        'tanggal_booking',
        'jam_booking',
        'alamat_house_call',
        'status',
    ];

    // Mengubah format kolom tanggal secara otomatis menjadi objek Carbon (memudahkan format tanggal di Blade)
    protected $casts = [
        'tanggal_booking' => 'date',
    ];
}
