<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Модели автомобилей</h2>
        <a href="{{ route('admin.car-models.create') }}" class="btn btn-primary">
            Создать
        </a>
    </div>

    <div class="mb-3 d-flex gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск по названию/бренду..." 
               class="form-control" style="max-width: 400px;">
        <select wire:model.live="comfort_category_id" class="form-select" style="max-width: 250px;">
            <option value="">Все категории</option>
            @foreach($comfort_categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Бренд</th>
                    <th>Модель</th>
                    <th>Категория комфорта</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($car_models as $model)
                    <tr>
                        <td>{{ $model->id }}</td>
                        <td>{{ $model->brand }}</td>
                        <td>{{ $model->name }}</td>
                        <td>{{ $model->comfortCategory->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.car-models.edit', $model->id) }}" class="btn btn-sm btn-outline-primary me-2">Редактировать</a>
                            <button wire:click="delete({{ $model->id }})" 
                                    wire:confirm="Вы уверены, что хотите удалить эту модель?" 
                                    class="btn btn-sm btn-outline-danger">Удалить</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Нет данных</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $car_models->links('livewire::bootstrap') }}
    </div>
</div>

