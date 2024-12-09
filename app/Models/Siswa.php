<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'nisn',
        'status_keluarga',
        'ttl',
        'anak_ke',
        'agama',
        'alamat',
        'asal_sekolah',
        'tgl_masuk',
        'diterima_kelas',
        'status',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
