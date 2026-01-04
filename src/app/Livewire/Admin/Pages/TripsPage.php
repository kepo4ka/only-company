<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Trip;
use Livewire\Component;
use Livewire\WithPagination;

class TripsPage extends Component
{
    use WithPagination;

    public $search = '';
    public $user_id = '';
    public $car_id = '';
    public $status = '';
    public $start_date = '';
    public $end_date = '';
    public $per_page = 15;

    public function delete($id)
    {
        $trip = Trip::findOrFail($id);
        $trip->delete();
        $this->dispatch('show-success', ['message' => 'Поездка удалена']);
        $this->resetPage();
    }

    public function updateStatus($id, $status)
    {
        $trip = Trip::findOrFail($id);
        $trip->update(['status' => $status]);
        $this->dispatch('show-success', ['message' => 'Статус обновлен']);
    }

    public function render()
    {
        $trips = Trip::with(['user', 'car.carModel.comfortCategory', 'car.driver'])
            ->when($this->user_id, function ($query) {
                $query->where('user_id', $this->user_id);
            })
            ->when($this->car_id, function ($query) {
                $query->where('car_id', $this->car_id);
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->when($this->start_date, function ($query) {
                $query->whereDate('start_time', '>=', $this->start_date);
            })
            ->when($this->end_date, function ($query) {
                $query->whereDate('end_time', '<=', $this->end_date);
            })
            ->orderBy('start_time', 'desc')
            ->paginate($this->per_page);

        $users = \App\Models\User::orderBy('name')->get();
        $cars = \App\Models\Car::with('carModel')->orderBy('license_plate')->get();

        return view('livewire.admin.pages.trips-page', [
            'trips' => $trips,
            'users' => $users,
            'cars' => $cars,
        ])->layout('layouts.admin', ['title' => 'Поездки']);
    }
}

