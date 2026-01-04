<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Автомобили</h2>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
            Создать
        </a>
    </div>

    <div class="mb-3 row g-2">
        <div class="col-md-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск по гос. номеру..." 
                   class="form-control">
        </div>
        <div class="col-md-3">
            <select wire:model.live="car_model_id" class="form-select">
                <option value="">Все модели</option>
                @foreach($car_models as $model)
                    <option value="{{ $model->id }}">{{ $model->brand }} {{ $model->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select wire:model.live="comfort_category_id" class="form-select">
                <option value="">Все категории</option>
                @foreach($comfort_categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select wire:model.live="status" class="form-select">
                <option value="">Все статусы</option>
                <option value="available">Доступен</option>
                <option value="unavailable">Недоступен</option>
                <option value="maintenance">На обслуживании</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Гос. номер</th>
                    <th>Модель</th>
                    <th>Водитель</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cars as $car)
                    <tr>
                        <td>{{ $car->id }}</td>
                        <td>{{ $car->license_plate }}</td>
                        <td>{{ $car->carModel->brand }} {{ $car->carModel->name }}</td>
                        <td>{{ $car->driver->name }}</td>
                        <td>
                            <select wire:change="updateStatus({{ $car->id }}, $event.target.value)" 
                                    class="form-select form-select-sm">
                                <option value="available" {{ $car->status === 'available' ? 'selected' : '' }}>Доступен</option>
                                <option value="unavailable" {{ $car->status === 'unavailable' ? 'selected' : '' }}>Недоступен</option>
                                <option value="maintenance" {{ $car->status === 'maintenance' ? 'selected' : '' }}>На обслуживании</option>
                            </select>
                        </td>
                        <td>
                            <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-sm btn-outline-primary me-2">Редактировать</a>
                            <button wire:click="delete({{ $car->id }})" 
                                    wire:confirm="Вы уверены, что хотите удалить этот автомобиль?" 
                                    class="btn btn-sm btn-outline-danger">Удалить</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Нет данных</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $cars->links('livewire::bootstrap') }}
    </div>
</div>

