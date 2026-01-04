<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Driver;
use Livewire\Component;

class DriverFormPage extends Component
{
    public $driver_id;
    public $name = '';
    public $phone = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:255',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $driver = Driver::findOrFail($id);
            $this->driver_id = $driver->id;
            $this->name = $driver->name;
            $this->phone = $driver->phone;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->driver_id) {
            $driver = Driver::findOrFail($this->driver_id);
            $driver->update([
                'name' => $this->name,
                'phone' => $this->phone,
            ]);
            session()->flash('success', 'Водитель обновлен');
        } else {
            Driver::create([
                'name' => $this->name,
                'phone' => $this->phone,
            ]);
            session()->flash('success', 'Водитель создан');
        }

        return redirect()->route('admin.drivers.index');
    }

    public function render()
    {
        return view('livewire.admin.pages.driver-form-page')
            ->layout('layouts.admin', ['title' => $this->driver_id ? 'Редактировать водителя' : 'Создать водителя']);
    }
}

