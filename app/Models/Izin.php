<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $fillable = [
        'user_id', 'jenis_izin', 'jam_keluar', 'jam_kembali', 'alasan', 'status', 'qr_code'
    ];

    // Relasi ke User (Siswa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}