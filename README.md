# super-octo-goggles

A **school management platform** built with **Laravel 11 + Livewire 3**, covering students, teachers, classes, subject schedules, and learning modules, with role based access (`RoleEnum`, `JenisKelaminEnum`).

## Features

- Admin controllers for: dashboard, students (Siswa), teachers (Guru), classes (Kelas), subject schedules (JadwalMataPelajaran), and learning modules (ModulPembelajaran), plus academic years (TahunAkademik)
- Role and permission management (`spatie/laravel-permission`)
- Livewire based UI
- Redis support (predis)

## Tech Stack

| Component | Technology |
|---|---|
| Framework | Laravel 11, PHP ^8.2 |
| UI | Livewire 3 |
| Permissions | spatie/laravel-permission |
| Cache | Redis (predis) |
| Dev | Breeze, Pint, Sail, Pest |

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

## Testing

```bash
php artisan test       # or: vendor/bin/pest
```

## Project Structure

Standard Laravel 11 layout, with `app/Enums/` (RoleEnum, JenisKelaminEnum), `app/Helpers/` (Column helper), and `app/Http/Controllers/Admin/` for the management modules.

## License

MIT (per `composer.json`).
