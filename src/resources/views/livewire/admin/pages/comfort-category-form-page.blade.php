<div>
    <h2 class="mb-4">{{ $category_id ? 'Редактировать категорию' : 'Создать категорию' }}</h2>

    <form wire:submit="save" class="bg-white p-4 rounded" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label" for="name">
                Название
            </label>
            <input type="text" 
                   wire:model="name" 
                   id="name"
                   class="form-control">
            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="level">
                Уровень
            </label>
            <input type="number" 
                   wire:model="level" 
                   id="level"
                   min="1"
                   class="form-control">
            @error('level') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Сохранить
            </button>
            <a href="{{ route('admin.comfort-categories.index') }}" class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</div>

