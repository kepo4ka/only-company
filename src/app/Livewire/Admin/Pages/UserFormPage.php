<?php

namespace App\Livewire\Admin\Pages;

use App\Models\User;
use App\Models\Position;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class UserFormPage extends Component
{
    public $user_id;
    public $name = '';
    public $email = '';
    public $password = '';
    public $position_id = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',
        'position_id' => 'required|exists:positions,id',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $user = User::findOrFail($id);
            $this->user_id = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->position_id = $user->position_id;
            $this->rules['email'] = 'required|email|unique:users,email,' . $user->id;
            $this->rules['password'] = 'nullable|string|min:8';
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'position_id' => $this->position_id,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->user_id) {
            $user = User::findOrFail($this->user_id);
            $user->update($data);
            session()->flash('success', 'Сотрудник обновлен');
        } else {
            User::create($data);
            session()->flash('success', 'Сотрудник создан');
        }

        return redirect()->route('admin.users.index');
    }

    public function render()
    {
        $positions = Position::orderBy('name')->get();

        return view('livewire.admin.pages.user-form-page', [
            'positions' => $positions,
        ])->layout('layouts.admin', ['title' => $this->user_id ? 'Редактировать сотрудника' : 'Создать сотрудника']);
    }
}

