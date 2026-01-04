<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Car;
use App\Models\Trip;
use App\Models\User;
use Livewire\Component;

class DashboardPage extends Component
{
    public function render()
    {
        $stats = [
            'total_cars' => Car::count(),
            'available_cars' => Car::where('status', 'available')->count(),
            'active_trips' => Trip::whereIn('status', ['planned', 'active'])->count(),
            'total_users' => User::count(),
        ];

        return view('livewire.admin.pages.dashboard-page', [
            'stats' => $stats,
        ])->layout('layouts.admin', ['title' => 'Dashboard']);
    }
}

