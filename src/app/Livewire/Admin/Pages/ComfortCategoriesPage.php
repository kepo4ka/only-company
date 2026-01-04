<?php

namespace App\Livewire\Admin\Pages;

use App\Models\ComfortCategory;
use Livewire\Component;
use Livewire\WithPagination;

class ComfortCategoriesPage extends Component
{
    use WithPagination;

    public $search = '';
    public $per_page = 15;

    public function delete($id)
    {
        $category = ComfortCategory::findOrFail($id);
        
        if ($category->carModels()->count() > 0) {
            $this->dispatch('show-error', ['message' => 'Нельзя удалить категорию, которая используется в моделях автомобилей']);
            return;
        }

        $category->delete();
        $this->dispatch('show-success', ['message' => 'Категория удалена']);
        $this->resetPage();
    }

    public function render()
    {
        $categories = ComfortCategory::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('level')
            ->paginate($this->per_page);

        return view('livewire.admin.pages.comfort-categories-page', [
            'categories' => $categories,
        ])->layout('layouts.admin', ['title' => 'Категории комфорта']);
    }
}

