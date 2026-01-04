<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Должности</h2>
        <a href="{{ route('admin.positions.create') }}" class="btn btn-primary">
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
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($positions as $position)
                    <tr>
                        <td>{{ $position->id }}</td>
                        <td>{{ $position->name }}</td>
                        <td>
                            <a href="{{ route('admin.positions.edit', $position->id) }}" class="btn btn-sm btn-outline-primary me-2">Редактировать</a>
                            <button wire:click="delete({{ $position->id }})" 
                                    wire:confirm="Вы уверены, что хотите удалить эту должность?" 
                                    class="btn btn-sm btn-outline-danger">Удалить</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Нет данных</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $positions->links('livewire::bootstrap') }}
    </div>
</div>

