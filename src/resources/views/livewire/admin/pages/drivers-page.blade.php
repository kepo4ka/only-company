<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Водители</h2>
        <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary">
            Создать
        </a>
    </div>

    <div class="mb-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск по имени/телефону..." 
               class="form-control" style="max-width: 400px;">
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Телефон</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($drivers as $driver)
                    <tr>
                        <td>{{ $driver->id }}</td>
                        <td>{{ $driver->name }}</td>
                        <td>{{ $driver->phone }}</td>
                        <td>
                            <a href="{{ route('admin.drivers.edit', $driver->id) }}" class="btn btn-sm btn-outline-primary me-2">Редактировать</a>
                            <button wire:click="delete({{ $driver->id }})" 
                                    wire:confirm="Вы уверены, что хотите удалить этого водителя?" 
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
        {{ $drivers->links('livewire::bootstrap') }}
    </div>
</div>

