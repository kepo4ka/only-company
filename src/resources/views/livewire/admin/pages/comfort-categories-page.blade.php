<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Категории комфорта</h2>
        <a href="{{ route('admin.comfort-categories.create') }}" class="btn btn-primary">
            Создать
        </a>
    </div>

    <div class="mb-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск..." 
               class="form-control" style="max-width: 400px;">
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Уровень</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->level }}</td>
                        <td>
                            <a href="{{ route('admin.comfort-categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary me-2">Редактировать</a>
                            <button wire:click="delete({{ $category->id }})" 
                                    wire:confirm="Вы уверены, что хотите удалить эту категорию?" 
                                    class="btn btn-sm btn-outline-danger">Удалить</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Нет данных</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $categories->links('livewire::bootstrap') }}
    </div>
</div>

