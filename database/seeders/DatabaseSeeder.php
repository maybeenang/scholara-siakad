<?php

namespace Database\Seeders;

use App\Models\JenisKelamin;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        JenisKelamin::insert([
            ['name' => 'L'],
            ['name' => 'P'],
        ]);

        $admin = Role::create(['name' => 'admin']);
        $guru = Role::create(['name' => 'guru']);
        $siswa = Role::create(['name' => 'siswa']);


        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
        ])->assignRole($admin);

        // fillable siswa
        //
        /*'nisn',*/
        /*'status_keluarga',*/
        /*'ttl',*/
        /*'anak_ke',*/
        /*'agama',*/
        /*'alamat',*/
        /*'asal_sekolah',*/
        /*'tgl_masuk',*/
        /*'diterima_kelas',*/
        /*'status',*/

        User::factory(100)->create()->each(function ($user) use ($guru, $siswa) {
            if ($user->id % 2 == 0) {
                $user->assignRole($guru);
                $user->guru()->create([
                    'nuptk' => $user->id . '1234567890',
                ]);
            } else {
                $user->assignRole($siswa);
                $user->siswa()->create([
                    'nisn' => $user->id . '1234567890',
                    'status_keluarga' => fake()->randomElement(['Anak kandung', 'Anak tiri', 'Anak angkat']),
                    'ttl' => fake()->city() . ', ' . fake()->date(),
                    'anak_ke' => fake()->numberBetween(1, 10),
                    'agama' => fake()->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu']),
                    'alamat' => fake()->address(),
                    'asal_sekolah' => fake()->company(),
                    'tgl_masuk' => fake()->date(),
                    'diterima_kelas' => fake()->randomElement(['X', 'XI', 'XII']),
                    'status' => fake()->randomElement(['Aktif', 'Tidak Aktif']),
                ]);
            }
        });

        $this->call([
            MenuSeeder::class,
            TahunAkademikSeeder::class,
            KelasSeeder::class,
            MataPelajaranSeeder::class,
            JadwalMataPelajaranSeeder::class,
        ]);

        // clear all cache
        cache()->flush();
    }
}
