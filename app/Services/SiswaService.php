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

        $result['agama'] = $siswa->agama->name;

        $result['status_keluarga'] = $siswa->statusKeluarga->name;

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
            'nomor_induk_siswa_nasional' => $result['nisn'],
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

    public function getDataOrangTuaSiswa(Siswa $siswa)
    {
        $result = [
            'nama_ayah' => $siswa['nama_ayah'],
            'nama_ibu' => $siswa['nama_ibu'],
            'alamat_orang_tua' => $siswa['alamat_orang_tua'],
            'pekerjaan_ayah' => $siswa['pekerjaan_ayah'],
            'pekerjaan_ibu' => $siswa['pekerjaan_ibu'],
            'nomor_telepon_ayah' => $siswa['nomor_telepon_ayah'],
            'nomor_telepon_ibu' => $siswa['nomor_telepon_ibu'],
        ];
        return $result;
    }

    public function getFormEditDataDiriSiswa(Siswa $siswa)
    {

        $data = $this->getDataDiriSiswa($siswa);

        foreach ($data as $key => $value) {
            // make array of object form
            $form[] = (object) [
                'label' => ucwords(str_replace('_', ' ', $key)),
                'name' => $key,
                'value' => $value,
                'type' => 'text',
                'required' => true,
                'disabled' => false,
            ];

            switch ($key) {
                case 'nomor_induk_siswa_nasional':
                    $form[count($form) - 1]->disabled = true;
                    break;
                case 'tempat_lahir_tanggal_lahir':
                    $form[count($form) - 1]->disabled = true;
                    break;
                case 'jenis_kelamin':
                    $form[count($form) - 1]->disabled = true;
                    $form[count($form) - 1]->type = 'select';
                    $form[count($form) - 1]->options = (new OptionService())->getSelectOptionsByCategoryKey('jenis_kelamin');

                    break;
                case 'status_dalam_keluarga':
                    $form[count($form) - 1]->type = 'select';
                    $form[count($form) - 1]->options = (new OptionService())->getSelectOptionsByCategoryKey('status_keluarga');
                    break;
                case 'agama':
                    $form[count($form) - 1]->type = 'select';
                    $form[count($form) - 1]->options = (new OptionService())->getSelectOptionsByCategoryKey('agama');
                    break;
                case 'alamat':
                    $form[count($form) - 1]->type = 'textarea';
                    break;
                case 'nomor_telepon':
                    $form[count($form) - 1]->type = 'tel';
                    break;
                case 'status':
                    $form[count($form) - 1]->type = 'select';
                    $form[count($form) - 1]->options = [
                        (object) ['value' => 'Aktif', 'label' => 'Aktif'],
                        (object) ['value' => 'Tidak Aktif', 'label' => 'Tidak Aktif'],
                    ];

                    break;
            }
        }

        return $form;
    }
}
