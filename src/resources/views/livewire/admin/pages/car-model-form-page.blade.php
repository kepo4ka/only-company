<div>
    <h2 class="mb-4">{{ $model_id ? 'Редактировать модель' : 'Создать модель' }}</h2>

    <form wire:submit="save" class="bg-white p-4 rounded" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label" for="brand">
                Бренд
            </label>
            <input type="text" 
                   wire:model="brand" 
                   id="brand"
                   class="form-control">
            @error('brand') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="name">
                Модель
            </label>
            <input type="text" 
                   wire:model="name" 
                   id="name"
                   class="form-control">
            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="comfort_category_id">
                Категория комфорта
            </label>
            <select wire:model="comfort_category_id" 
                    id="comfort_category_id"
                    class="form-select">
                <option value="">Выберите категорию</option>
                @foreach($comfort_categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }} (уровень {{ $category->level }})</option>
                @endforeach
            </select>
            @error('comfort_category_id') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Сохранить
            </button>
            <a href="{{ route('admin.car-models.index') }}" class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</div>

