<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Position;
use Livewire\Component;
use Livewire\WithPagination;

class PositionsPage extends Component
{
    use WithPagination;

    public $search = '';
    public $per_page = 15;

    public function delete($id)
    {
        $position = Position::findOrFail($id);
        
        if ($position->users()->count() > 0) {
            $this->dispatch('show-error', ['message' => 'Нельзя удалить должность, которая назначена сотрудникам']);
            return;
        }

        $position->delete();
        $this->dispatch('show-success', ['message' => 'Должность удалена']);
        $this->resetPage();
    }

    public function render()
    {
        $positions = Position::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate($this->per_page);

        return view('livewire.admin.pages.positions-page', [
            'positions' => $positions,
        ])->layout('layouts.admin', ['title' => 'Должности']);
    }
}

