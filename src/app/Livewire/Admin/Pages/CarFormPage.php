<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Car;
use App\Models\CarModel;
use App\Models\Driver;
use Livewire\Component;

class CarFormPage extends Component
{
    public $car_id;
    public $car_model_id = '';
    public $driver_id = '';
    public $license_plate = '';
    public $status = 'available';

    protected $rules = [
        'car_model_id' => 'required|exists:car_models,id',
        'driver_id' => 'required|exists:drivers,id',
        'license_plate' => 'required|string|max:255',
        'status' => 'required|in:available,unavailable,maintenance',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $car = Car::findOrFail($id);
            $this->car_id = $car->id;
            $this->car_model_id = $car->car_model_id;
            $this->driver_id = $car->driver_id;
            $this->license_plate = $car->license_plate;
            $this->status = $car->status;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->car_id) {
            $car = Car::findOrFail($this->car_id);
            $car->update([
                'car_model_id' => $this->car_model_id,
                'driver_id' => $this->driver_id,
                'license_plate' => $this->license_plate,
                'status' => $this->status,
            ]);
            session()->flash('success', 'Автомобиль обновлен');
        } else {
            Car::create([
                'car_model_id' => $this->car_model_id,
                'driver_id' => $this->driver_id,
                'license_plate' => $this->license_plate,
                'status' => $this->status,
            ]);
            session()->flash('success', 'Автомобиль создан');
        }

        return redirect()->route('admin.cars.index');
    }

    public function render()
    {
        $car_models = CarModel::orderBy('brand')->orderBy('name')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('livewire.admin.pages.car-form-page', [
            'car_models' => $car_models,
            'drivers' => $drivers,
        ])->layout('layouts.admin', ['title' => $this->car_id ? 'Редактировать автомобиль' : 'Создать автомобиль']);
    }
}

