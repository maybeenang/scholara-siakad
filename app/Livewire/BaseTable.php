<?php

namespace App\Livewire;

use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

abstract class BaseTable extends Component
{
    use WithPagination;

    #[Url()]
    public $search = '';

    public $actionView = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public $perPage = 10;

    public abstract function query(): \Illuminate\Database\Eloquent\Builder;

    public abstract function columns(): array;

    public function data()
    {
        return $this->query()
            ->when($this->search, fn($query, $search) => $query->where('name', 'like', "%$search%"))
            ->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.base-table');
    }
}
