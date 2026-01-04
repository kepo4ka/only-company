<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Поездки</h2>
        <a href="{{ route('admin.trips.create') }}" class="btn btn-primary">
            Создать
        </a>
    </div>

    <div class="mb-3 row g-2">
        <div class="col-md-2">
            <select wire:model.live="user_id" class="form-select">
                <option value="">Все сотрудники</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select wire:model.live="car_id" class="form-select">
                <option value="">Все автомобили</option>
                @foreach($cars as $car)
                    <option value="{{ $car->id }}">{{ $car->license_plate }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select wire:model.live="status" class="form-select">
                <option value="">Все статусы</option>
                <option value="planned">Запланирована</option>
                <option value="active">Активна</option>
                <option value="completed">Завершена</option>
                <option value="cancelled">Отменена</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" wire:model.live="start_date" class="form-control" placeholder="Дата начала">
        </div>
        <div class="col-md-3">
            <input type="date" wire:model.live="end_date" class="form-control" placeholder="Дата окончания">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Сотрудник</th>
                    <th>Автомобиль</th>
                    <th>Начало</th>
                    <th>Окончание</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trips as $trip)
                    <tr>
                        <td>{{ $trip->id }}</td>
                        <td>{{ $trip->user->name }}</td>
                        <td>
                            {{ $trip->car->license_plate }}<br>
                            <small class="text-muted">{{ $trip->car->carModel->brand }} {{ $trip->car->carModel->name }}</small>
                        </td>
                        <td>{{ $trip->start_time->format('d.m.Y H:i') }}</td>
                        <td>{{ $trip->end_time->format('d.m.Y H:i') }}</td>
                        <td>
                            <select wire:change="updateStatus({{ $trip->id }}, $event.target.value)" 
                                    class="form-select form-select-sm">
                                <option value="planned" {{ $trip->status === 'planned' ? 'selected' : '' }}>Запланирована</option>
                                <option value="active" {{ $trip->status === 'active' ? 'selected' : '' }}>Активна</option>
                                <option value="completed" {{ $trip->status === 'completed' ? 'selected' : '' }}>Завершена</option>
                                <option value="cancelled" {{ $trip->status === 'cancelled' ? 'selected' : '' }}>Отменена</option>
                            </select>
                        </td>
                        <td>
                            <a href="{{ route('admin.trips.edit', $trip->id) }}" class="btn btn-sm btn-outline-primary me-2">Редактировать</a>
                            <button wire:click="delete({{ $trip->id }})" 
                                    wire:confirm="Вы уверены, что хотите удалить эту поездку?" 
                                    class="btn btn-sm btn-outline-danger">Удалить</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Нет данных</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $trips->links('livewire::bootstrap') }}
    </div>
</div>

