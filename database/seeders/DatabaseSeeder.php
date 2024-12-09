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
    }
}
