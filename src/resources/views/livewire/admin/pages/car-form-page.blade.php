<div>
    <h2 class="mb-4">{{ $car_id ? 'Редактировать автомобиль' : 'Создать автомобиль' }}</h2>

    <form wire:submit="save" class="bg-white p-4 rounded" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label" for="car_model_id">
                Модель автомобиля
            </label>
            <select wire:model="car_model_id" 
                    id="car_model_id"
                    class="form-select">
                <option value="">Выберите модель</option>
                @foreach($car_models as $model)
                    <option value="{{ $model->id }}">{{ $model->brand }} {{ $model->name }}</option>
                @endforeach
            </select>
            @error('car_model_id') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="driver_id">
                Водитель
            </label>
            <select wire:model="driver_id" 
                    id="driver_id"
                    class="form-select">
                <option value="">Выберите водителя</option>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->name }} ({{ $driver->phone }})</option>
                @endforeach
            </select>
            @error('driver_id') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="license_plate">
                Гос. номер
            </label>
            <input type="text" 
                   wire:model="license_plate" 
                   id="license_plate"
                   class="form-control">
            @error('license_plate') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="status">
                Статус
            </label>
            <select wire:model="status" 
                    id="status"
                    class="form-select">
                <option value="available">Доступен</option>
                <option value="unavailable">Недоступен</option>
                <option value="maintenance">На обслуживании</option>
            </select>
            @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Сохранить
            </button>
            <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</div>

