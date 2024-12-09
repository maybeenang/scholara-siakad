<?php

namespace App\Services;

use App\Enums\JenisKelaminEnum;
use App\Models\Siswa;
use Carbon\Carbon;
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

    public function getDataDiriSiswa(Siswa $siswa)
    {
        $siswa->load('user');

        $result = null;

        foreach ($siswa->toArray() as $key => $value) {
            switch ($key) {
                case 'user':
                    $result['nama_lengkap'] = $value['name'];
                    $result['telepon'] = $value['telepon'];
                    break;
                case 'ttl':
                    $result['tempat_lahir_tanggal_lahir'] = $value;
                    break;
                default:
                    $result[$key] = $value;
                    break;
            }
        }

        $result['jenis_kelamin'] = JenisKelaminEnum::from($siswa->user->jenisKelamin->name)->label();

        // remove unnecessary keys
        unset(
            $result['id'],
            $result['user_id'],
            $result['created_at'],
            $result['updated_at']
        );

        // reordering keys
        $result = [
            'nama_lengkap' => $result['nama_lengkap'],
            'nama_induk_siswa_nasional' => $result['nisn'],
            'tempat_lahir_tanggal_lahir' => $result['tempat_lahir_tanggal_lahir'],
            'jenis_kelamin' => $result['jenis_kelamin'],
            'status_dalam_keluarga' => $result['status_keluarga'],
            'anak_ke' => $result['anak_ke'],
            'agama' => $result['agama'],
            'alamat' => $result['alamat'],
            'nomor_telepon' => $result['telepon'],
            'asal_sekolah' => $result['asal_sekolah'],
            'tanggal_diterima' => Carbon::parse($result['tgl_masuk'], 'UTC')->format('d M Y'),
            'diterima_dikelas' => $result['diterima_kelas'],
            'kelas_saat_ini' => '-',
            'status' => $result['status'],
        ];

        return $result;
    }
}
