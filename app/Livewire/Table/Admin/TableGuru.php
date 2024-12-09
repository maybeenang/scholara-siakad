<?php

namespace App\Livewire\Table\Admin;

use App\Helpers\Column;
use App\Livewire\BaseTable;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class TableGuru extends BaseTable
{

    public function query(): Builder
    {
        return User::query()->with([
            'guru',
            'jenisKelamin',
        ])->role('guru');
    }

    public function columns(): array
    {
        return [
            Column::make('name', 'Nama'),
            Column::make('guru.nuptk', 'NUPTK'),
            Column::make('jenisKelamin.name', 'Jenis Kelamin'),
            Column::make('telepon', 'Telepon'),
        ];
    }
}
