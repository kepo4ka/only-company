<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Trip;
use App\Models\User;
use App\Models\Car;
use Livewire\Component;

class TripFormPage extends Component
{
    public $trip_id;
    public $user_id = '';
    public $car_id = '';
    public $start_time = '';
    public $end_time = '';
    public $status = 'planned';

    protected $rules = [
        'user_id' => 'required|exists:users,id',
        'car_id' => 'required|exists:cars,id',
        'start_time' => 'required|date|after_or_equal:now',
        'end_time' => 'required|date|after:start_time',
        'status' => 'required|in:planned,active,completed,cancelled',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $trip = Trip::findOrFail($id);
            $this->trip_id = $trip->id;
            $this->user_id = $trip->user_id;
            $this->car_id = $trip->car_id;
            $this->start_time = $trip->start_time->format('Y-m-d\TH:i');
            $this->end_time = $trip->end_time->format('Y-m-d\TH:i');
            $this->status = $trip->status;
            $this->rules['start_time'] = 'required|date';
        }
    }

    public function updatedCarId()
    {
        $this->validateOnly('car_id');
    }

    public function updatedStartTime()
    {
        $this->validateOnly('start_time');
    }

    public function updatedEndTime()
    {
        $this->validateOnly('end_time');
    }

    public function save()
    {
        $this->validate();

        if (!$this->checkCarAvailability()) {
            $this->addError('car_id', 'Автомобиль недоступен на указанный период');
            return;
        }

        if (!$this->checkUserAccess()) {
            $this->addError('car_id', 'Сотрудник не имеет доступа к категории комфорта этого автомобиля');
            return;
        }

        $data = [
            'user_id' => $this->user_id,
            'car_id' => $this->car_id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'status' => $this->status,
        ];

        if ($this->trip_id) {
            $trip = Trip::findOrFail($this->trip_id);
            $trip->update($data);
            session()->flash('success', 'Поездка обновлена');
        } else {
            Trip::create($data);
            session()->flash('success', 'Поездка создана');
        }

        return redirect()->route('admin.trips.index');
    }

    protected function checkCarAvailability(): bool
    {
        if (!$this->car_id || !$this->start_time || !$this->end_time) {
            return true;
        }

        $car = Car::findOrFail($this->car_id);
        
        if ($car->status !== 'available') {
            return false;
        }

        $conflicting_trips = Trip::where('car_id', $this->car_id)
            ->where('id', '!=', $this->trip_id ?? 0)
            ->whereIn('status', ['planned', 'active'])
            ->where(function ($query) {
                $query->whereBetween('start_time', [$this->start_time, $this->end_time])
                      ->orWhereBetween('end_time', [$this->start_time, $this->end_time])
                      ->orWhere(function ($q) {
                          $q->where('start_time', '<=', $this->start_time)
                            ->where('end_time', '>=', $this->end_time);
                      });
            })
            ->exists();

        return !$conflicting_trips;
    }

    protected function checkUserAccess(): bool
    {
        if (!$this->user_id || !$this->car_id) {
            return true;
        }

        $user = User::with('position.comfortCategories')->findOrFail($this->user_id);
        $car = Car::with('carModel.comfortCategory')->findOrFail($this->car_id);

        if (!$user->position || !$car->carModel->comfortCategory) {
            return false;
        }

        return $user->position->comfortCategories->contains($car->carModel->comfortCategory);
    }

    public function render()
    {
        $users = User::with('position')->orderBy('name')->get();
        $cars = Car::with(['carModel.comfortCategory', 'driver'])
            ->where('status', 'available')
            ->orderBy('license_plate')
            ->get();

        return view('livewire.admin.pages.trip-form-page', [
            'users' => $users,
            'cars' => $cars,
        ])->layout('layouts.admin', ['title' => $this->trip_id ? 'Редактировать поездку' : 'Создать поездку']);
    }
}

