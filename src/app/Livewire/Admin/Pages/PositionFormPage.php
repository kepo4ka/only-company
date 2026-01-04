<?php

namespace App\Livewire\Admin\Pages;

use App\Models\ComfortCategory;
use App\Models\Position;
use Livewire\Component;

class PositionFormPage extends Component
{
    public $position_id;
    public $name = '';
    public $comfort_category_ids = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'comfort_category_ids' => 'array',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $position = Position::with('comfortCategories')->findOrFail($id);
            $this->position_id = $position->id;
            $this->name = $position->name;
            $this->comfort_category_ids = $position->comfortCategories->pluck('id')->toArray();
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->position_id) {
            $position = Position::findOrFail($this->position_id);
            $position->update(['name' => $this->name]);
            $position->comfortCategories()->sync($this->comfort_category_ids);
            session()->flash('success', 'Должность обновлена');
        } else {
            $position = Position::create(['name' => $this->name]);
            $position->comfortCategories()->sync($this->comfort_category_ids);
            session()->flash('success', 'Должность создана');
        }

        return redirect()->route('admin.positions.index');
    }

    public function render()
    {
        $comfort_categories = ComfortCategory::orderBy('level')->get();

        return view('livewire.admin.pages.position-form-page', [
            'comfort_categories' => $comfort_categories,
        ])->layout('layouts.admin', ['title' => $this->position_id ? 'Редактировать должность' : 'Создать должность']);
    }
}

