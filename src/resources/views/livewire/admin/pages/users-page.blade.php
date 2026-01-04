<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Сотрудники</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            Создать
        </a>
    </div>

    <div class="mb-3 d-flex gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск по имени/email..." 
               class="form-control" style="max-width: 400px;">
        <select wire:model.live="position_id" class="form-select" style="max-width: 250px;">
            <option value="">Все должности</option>
            @foreach($positions as $position)
                <option value="{{ $position->id }}">{{ $position->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Должность</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->position->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary me-2">Редактировать</a>
                            <button wire:click="delete({{ $user->id }})" 
                                    wire:confirm="Вы уверены, что хотите удалить этого сотрудника?" 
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
        {{ $users->links('livewire::bootstrap') }}
    </div>
</div>

