<?php

namespace App\Livewire\Admin\Pages;

use App\Models\CarModel;
use App\Models\ComfortCategory;
use Livewire\Component;

class CarModelFormPage extends Component
{
    public $model_id;
    public $name = '';
    public $brand = '';
    public $comfort_category_id = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'brand' => 'required|string|max:255',
        'comfort_category_id' => 'required|exists:comfort_categories,id',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $model = CarModel::findOrFail($id);
            $this->model_id = $model->id;
            $this->name = $model->name;
            $this->brand = $model->brand;
            $this->comfort_category_id = $model->comfort_category_id;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->model_id) {
            $model = CarModel::findOrFail($this->model_id);
            $model->update([
                'name' => $this->name,
                'brand' => $this->brand,
                'comfort_category_id' => $this->comfort_category_id,
            ]);
            session()->flash('success', 'Модель обновлена');
        } else {
            CarModel::create([
                'name' => $this->name,
                'brand' => $this->brand,
                'comfort_category_id' => $this->comfort_category_id,
            ]);
            session()->flash('success', 'Модель создана');
        }

        return redirect()->route('admin.car-models.index');
    }

    public function render()
    {
        $comfort_categories = ComfortCategory::orderBy('level')->get();

        return view('livewire.admin.pages.car-model-form-page', [
            'comfort_categories' => $comfort_categories,
        ])->layout('layouts.admin', ['title' => $this->model_id ? 'Редактировать модель' : 'Создать модель']);
    }
}

