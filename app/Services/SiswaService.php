<?php

namespace App\Services;

use App\Enums\JenisKelaminEnum;
use App\Models\Siswa;
use Illuminate\Support\Facades\Cache;

class SiswaService
{
    public function __construct()
    {
        //
    }


    public function getJumlahSiswa()
    {
        return Cache::remember('siswa.jumlah', now()->addHours(1), function () {
            return (object) [
                'total' => Siswa::count(),
                'lakiLaki' => Siswa::whereHas('user.jenisKelamin', function ($q) {
                    $q->where('name', JenisKelaminEnum::LAKILAKI->value);
                })->count(),
                'perempuan' => Siswa::whereHas('user.jenisKelamin', function ($q) {
                    $q->where('name', JenisKelaminEnum::PEREMPUAN->value);
                })->count(),
            ];
        });
    }
}
