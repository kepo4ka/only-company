<?php

namespace App\Livewire\Admin\Pages;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LoginPage extends Component
{
    public $email = '';
    public $password = '';

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function mount()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
    }

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            return redirect()->route('admin.dashboard');
        }

        $this->addError('email', 'Неверные учетные данные');
    }

    public function render()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('livewire.admin.pages.login-page')
            ->layout('layouts.auth', ['title' => 'Вход в админ-панель']);
    }
}

