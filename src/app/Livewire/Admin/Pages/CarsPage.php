<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Car;
use Livewire\Component;
use Livewire\WithPagination;

class CarsPage extends Component
{
    use WithPagination;

    public $search = '';
    public $car_model_id = '';
    public $comfort_category_id = '';
    public $status = '';
    public $driver_id = '';
    public $per_page = 15;

    public function delete($id)
    {
        $car = Car::findOrFail($id);
        
        if ($car->trips()->count() > 0) {
            $this->dispatch('show-error', ['message' => 'Нельзя удалить автомобиль, который используется в поездках']);
            return;
        }

        $car->delete();
        $this->dispatch('show-success', ['message' => 'Автомобиль удален']);
        $this->resetPage();
    }

    public function updateStatus($id, $status)
    {
        $car = Car::findOrFail($id);
        $car->update(['status' => $status]);
        $this->dispatch('show-success', ['message' => 'Статус обновлен']);
    }

    public function render()
    {
        $cars = Car::with(['carModel.comfortCategory', 'driver'])
            ->when($this->search, function ($query) {
                $query->where('license_plate', 'like', '%' . $this->search . '%');
            })
            ->when($this->car_model_id, function ($query) {
                $query->where('car_model_id', $this->car_model_id);
            })
            ->when($this->comfort_category_id, function ($query) {
                $query->whereHas('carModel', function ($q) {
                    $q->where('comfort_category_id', $this->comfort_category_id);
                });
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->when($this->driver_id, function ($query) {
                $query->where('driver_id', $this->driver_id);
            })
            ->orderBy('license_plate')
            ->paginate($this->per_page);

        $car_models = \App\Models\CarModel::orderBy('brand')->orderBy('name')->get();
        $comfort_categories = \App\Models\ComfortCategory::orderBy('level')->get();
        $drivers = \App\Models\Driver::orderBy('name')->get();

        return view('livewire.admin.pages.cars-page', [
            'cars' => $cars,
            'car_models' => $car_models,
            'comfort_categories' => $comfort_categories,
            'drivers' => $drivers,
        ])->layout('layouts.admin', ['title' => 'Автомобили']);
    }
}

