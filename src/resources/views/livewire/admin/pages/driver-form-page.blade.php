<div>
    <h2 class="mb-4">{{ $driver_id ? 'Редактировать водителя' : 'Создать водителя' }}</h2>

    <form wire:submit="save" class="bg-white p-4 rounded" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label" for="name">
                Имя
            </label>
            <input type="text" 
                   wire:model="name" 
                   id="name"
                   class="form-control">
            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="phone">
                Телефон
            </label>
            <input type="text" 
                   wire:model="phone" 
                   id="phone"
                   class="form-control">
            @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Сохранить
            </button>
            <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</div>

