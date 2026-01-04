<?php

namespace App\Livewire\Admin\Pages;

use App\Models\ComfortCategory;
use Livewire\Component;

class ComfortCategoryFormPage extends Component
{
    public $category_id;
    public $name = '';
    public $level = 1;

    protected $rules = [
        'name' => 'required|string|max:255',
        'level' => 'required|integer|min:1',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $category = ComfortCategory::findOrFail($id);
            $this->category_id = $category->id;
            $this->name = $category->name;
            $this->level = $category->level;
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->category_id) {
            $category = ComfortCategory::findOrFail($this->category_id);
            $category->update([
                'name' => $this->name,
                'level' => $this->level,
            ]);
            session()->flash('success', 'Категория обновлена');
        } else {
            ComfortCategory::create([
                'name' => $this->name,
                'level' => $this->level,
            ]);
            session()->flash('success', 'Категория создана');
        }

        return redirect()->route('admin.comfort-categories.index');
    }

    public function render()
    {
        return view('livewire.admin.pages.comfort-category-form-page')
            ->layout('layouts.admin', ['title' => $this->category_id ? 'Редактировать категорию' : 'Создать категорию']);
    }
}

