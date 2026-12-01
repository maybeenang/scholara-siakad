<?php

namespace Database\Seeders;

use App\Models\{Guru, JadwalMataPelajaran, Kelas, MataPelajaran, Option, OptionCategory, Siswa, TahunAkademik, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

/** Fictional, repeatable data for a disposable local or test database only. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing') || config('database.default') !== 'sqlite' || ! env('DEMO_SEED_ENABLED', false) || basename(config('database.connections.sqlite.database')) !== 'demo.sqlite') {
            throw new \RuntimeException('DemoSeeder requires a local/testing environment, DEMO_SEED_ENABLED=true, and a dedicated SQLite demo.sqlite database.');
        }

        DB::transaction(function () {
            $options = [];
            foreach ([
                'jenis_kelamin' => ['Jenis Kelamin', ['L', 'P']],
                'agama' => ['Agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu']],
                'status_keluarga' => ['Status Keluarga', ['Anak Kandung', 'Anak Tiri', 'Anak Angkat']],
            ] as $key => [$name, $values]) {
                $category = OptionCategory::firstOrCreate(['key' => $key], ['name' => $name]);
                foreach ($values as $value) {
                    $options[$key][] = Option::firstOrCreate(['option_category_id' => $category->id, 'name' => $value]);
                }
            }
            if (DB::table('menus')->count() === 0 && DB::table('menu_statuses')->count() === 0 && DB::table('menu_locations')->count() === 0) {
                $this->call(MenuSeeder::class);
            }
            foreach (['admin', 'guru', 'siswa'] as $role) {
                Role::findOrCreate($role, 'web');
            }
            $makeUser = function ($name, $email, $role, $gender = 0) use ($options) {
                $user = User::firstOrCreate(['email' => $email], [
                    'name' => $name, 'password' => 'demo-password', 'jenis_kelamin_id' => $options['jenis_kelamin'][$gender % 2]->id,
                ]);
                $user->assignRole($role);
                return $user;
            };
            $makeUser('Admin Demo', 'admin@example.test', 'admin');
            $teachers = [];
            $subjects = ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Biologi', 'Fisika', 'Sejarah'];
            foreach ($subjects as $i => $subject) {
                $user = $makeUser('Guru Demo '.($i + 1), 'guru'.($i + 1).'@example.test', 'guru', $i);
                $teachers[] = Guru::firstOrCreate(['user_id' => $user->id], ['nuptk' => sprintf('990000%010d', $i + 1)]);
            }
            $year = now()->month >= 7 ? now()->year : now()->year - 1;
            foreach ([$year - 1, $year] as $start) {
                $term = TahunAkademik::firstOrCreate(['name' => $start.'/'.($start + 1)], ['mulai' => "$start-07-01", 'selesai' => ($start + 1).'-06-30']);
            }
            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            for ($grade = 10; $grade <= 12; $grade++) {
                for ($number = 1; $number <= 2; $number++) {
                    $class = Kelas::firstOrCreate(['name' => "$grade-$number", 'tahun_akademik_id' => $term->id], ['kelas' => (string) $grade, 'nomor' => (string) $number]);
                    foreach ($subjects as $i => $subject) {
                        $lesson = MataPelajaran::firstOrCreate(['name' => $subject, 'kelas_id' => $class->id], ['guru_id' => $teachers[$i]->id]);
                        $hour = 7 + (($i + ($grade - 10) * 2 + $number - 1) % 6);
                        JadwalMataPelajaran::firstOrCreate(['mata_pelajaran_id' => $lesson->id, 'hari' => $days[$i % 5]], ['jam_mulai' => sprintf('%02d:00:00', $hour), 'jam_selesai' => sprintf('%02d:45:00', $hour)]);
                    }
                    for ($n = 1; $n <= 8; $n++) {
                        $index = ($grade - 10) * 16 + ($number - 1) * 8 + $n;
                        $user = $makeUser('Siswa Demo '.sprintf('%02d', $index), 'siswa'.$index.'@example.test', 'siswa', $index);
                        $student = Siswa::firstOrCreate(['user_id' => $user->id], [
                            'nisn' => sprintf('990%07d', $index), 'agama_id' => $options['agama'][$index % 6]->id,
                            'status_keluarga_id' => $options['status_keluarga'][0]->id, 'ttl' => 'Kota Contoh, 01 Januari 2010',
                            'anak_ke' => (string) (($index % 3) + 1), 'alamat' => 'Jalan Contoh No. '.$index,
                            'asal_sekolah' => 'SMP Contoh', 'tgl_masuk' => "$year-07-01", 'diterima_kelas' => '10', 'status' => 'Aktif',
                            'nama_ayah' => 'Orang Tua Demo A'.$index, 'nama_ibu' => 'Orang Tua Demo B'.$index,
                            'alamat_orang_tua' => 'Jalan Contoh No. '.$index, 'pekerjaan_ayah' => 'Wiraswasta', 'pekerjaan_ibu' => 'Wiraswasta',
                            'nomor_telepon_ayah' => '0000000000', 'nomor_telepon_ibu' => '0000000000',
                        ]);
                        DB::table('kelas_siswa')->updateOrInsert(['kelas_id' => $class->id, 'siswa_id' => $student->id], ['updated_at' => now(), 'created_at' => now()]);
                    }
                }
            }
        });
    }
}
