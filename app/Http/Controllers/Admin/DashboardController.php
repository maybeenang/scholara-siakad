<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Guru, JadwalMataPelajaran, Kelas, MataPelajaran, Siswa, TahunAkademik};

class DashboardController extends Controller
{
    public function index()
    {
        return view('pages.admin.dashboard.index', [
            'stats' => [
                ['label' => 'Siswa terdaftar', 'value' => Siswa::count(), 'icon' => 'fa-user-graduate', 'note' => 'Data siswa'],
                ['label' => 'Tenaga pengajar', 'value' => Guru::count(), 'icon' => 'fa-person-chalkboard', 'note' => 'Data guru'],
                ['label' => 'Ruang kelas', 'value' => Kelas::count(), 'icon' => 'fa-door-open', 'note' => 'Seluruh kelas'],
                ['label' => 'Mata pelajaran', 'value' => MataPelajaran::count(), 'icon' => 'fa-book-open', 'note' => 'Pelajaran per kelas'],
            ],
            'term' => TahunAkademik::whereDate('mulai', '<=', now())->whereDate('selesai', '>=', now())->first(),
            'classes' => Kelas::with('tahunAkademik')->orderBy('kelas')->orderBy('nomor')->limit(6)->get(),
            'schedules' => JadwalMataPelajaran::with(['mataPelajaran.kelas', 'mataPelajaran.guru.user'])->orderBy('jam_mulai')->limit(5)->get(),
        ]);
    }
}
