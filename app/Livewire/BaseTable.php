<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

abstract class BaseTable extends Component
{
    use WithPagination;

    public $search = '';

    public $perPage = 10;

    public $title = 'Data Table';

    public abstract function query(): \Illuminate\Database\Eloquent\Builder;

    public abstract function columns(): array;

    public function data()
    {
        return $this->query()->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.base-table');
    }
}
