<div>
    <h2 class="mb-4">{{ $position_id ? 'Редактировать должность' : 'Создать должность' }}</h2>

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
            <label class="form-label">
                Категории комфорта
            </label>
            @foreach($comfort_categories as $category)
                <div class="form-check">
                    <input type="checkbox" 
                           wire:model="comfort_category_ids" 
                           value="{{ $category->id }}"
                           class="form-check-input"
                           id="category_{{ $category->id }}">
                    <label class="form-check-label" for="category_{{ $category->id }}">
                        {{ $category->name }} (уровень {{ $category->level }})
                    </label>
                </div>
            @endforeach
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Сохранить
            </button>
            <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</div>

