<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Driver;
use Livewire\Component;
use Livewire\WithPagination;

class DriversPage extends Component
{
    use WithPagination;

    public $search = '';
    public $per_page = 15;

    public function delete($id)
    {
        $driver = Driver::findOrFail($id);
        
        if ($driver->cars()->count() > 0) {
            $this->dispatch('show-error', ['message' => 'Нельзя удалить водителя, который закреплен за автомобилями']);
            return;
        }

        $driver->delete();
        $this->dispatch('show-success', ['message' => 'Водитель удален']);
        $this->resetPage();
    }

    public function render()
    {
        $drivers = Driver::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('name')
            ->paginate($this->per_page);

        return view('livewire.admin.pages.drivers-page', [
            'drivers' => $drivers,
        ])->layout('layouts.admin', ['title' => 'Водители']);
    }
}

