<?php

namespace App\Livewire\Admin\Pages;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UsersPage extends Component
{
    use WithPagination;

    public $search = '';
    public $position_id = '';
    public $per_page = 15;

    public function delete($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            $this->dispatch('show-error', ['message' => 'Нельзя удалить самого себя']);
            return;
        }

        if ($user->trips()->count() > 0) {
            $this->dispatch('show-error', ['message' => 'Нельзя удалить сотрудника, который имеет поездки']);
            return;
        }

        $user->delete();
        $this->dispatch('show-success', ['message' => 'Сотрудник удален']);
        $this->resetPage();
    }

    public function render()
    {
        $users = User::with('position')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->position_id, function ($query) {
                $query->where('position_id', $this->position_id);
            })
            ->orderBy('name')
            ->paginate($this->per_page);

        $positions = \App\Models\Position::orderBy('name')->get();

        return view('livewire.admin.pages.users-page', [
            'users' => $users,
            'positions' => $positions,
        ])->layout('layouts.admin', ['title' => 'Сотрудники']);
    }
}

