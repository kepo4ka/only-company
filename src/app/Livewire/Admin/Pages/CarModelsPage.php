<?php

namespace App\Livewire\Admin\Pages;

use App\Models\CarModel;
use Livewire\Component;
use Livewire\WithPagination;

class CarModelsPage extends Component
{
    use WithPagination;

    public $search = '';
    public $comfort_category_id = '';
    public $per_page = 15;

    public function delete($id)
    {
        $model = CarModel::findOrFail($id);
        
        if ($model->cars()->count() > 0) {
            $this->dispatch('show-error', ['message' => 'Нельзя удалить модель, которая используется в автомобилях']);
            return;
        }

        $model->delete();
        $this->dispatch('show-success', ['message' => 'Модель удалена']);
        $this->resetPage();
    }

    public function render()
    {
        $car_models = CarModel::with('comfortCategory')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('brand', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->comfort_category_id, function ($query) {
                $query->where('comfort_category_id', $this->comfort_category_id);
            })
            ->orderBy('brand')
            ->orderBy('name')
            ->paginate($this->per_page);

        $comfort_categories = \App\Models\ComfortCategory::orderBy('level')->get();

        return view('livewire.admin.pages.car-models-page', [
            'car_models' => $car_models,
            'comfort_categories' => $comfort_categories,
        ])->layout('layouts.admin', ['title' => 'Модели автомобилей']);
    }
}

