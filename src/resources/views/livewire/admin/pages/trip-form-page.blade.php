<div>
    <h2 class="mb-4">{{ $trip_id ? 'Редактировать поездку' : 'Создать поездку' }}</h2>

    <form wire:submit="save" class="bg-white p-4 rounded" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label" for="user_id">
                Сотрудник
            </label>
            <select wire:model="user_id" 
                    id="user_id"
                    class="form-select">
                <option value="">Выберите сотрудника</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->position->name ?? '-' }})</option>
                @endforeach
            </select>
            @error('user_id') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="car_id">
                Автомобиль
            </label>
            <select wire:model="car_id" 
                    id="car_id"
                    class="form-select">
                <option value="">Выберите автомобиль</option>
                @foreach($cars as $car)
                    <option value="{{ $car->id }}">
                        {{ $car->license_plate }} - {{ $car->carModel->brand }} {{ $car->carModel->name }} 
                        ({{ $car->carModel->comfortCategory->name ?? '-' }})
                    </option>
                @endforeach
            </select>
            @error('car_id') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="start_time">
                Начало поездки
            </label>
            <input type="datetime-local" 
                   wire:model="start_time" 
                   id="start_time"
                   class="form-control">
            @error('start_time') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="end_time">
                Окончание поездки
            </label>
            <input type="datetime-local" 
                   wire:model="end_time" 
                   id="end_time"
                   class="form-control">
            @error('end_time') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="status">
                Статус
            </label>
            <select wire:model="status" 
                    id="status"
                    class="form-select">
                <option value="planned">Запланирована</option>
                <option value="active">Активна</option>
                <option value="completed">Завершена</option>
                <option value="cancelled">Отменена</option>
            </select>
            @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Сохранить
            </button>
            <a href="{{ route('admin.trips.index') }}" class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</div>

