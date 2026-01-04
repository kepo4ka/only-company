<div>
    <h2 class="mb-4">{{ $user_id ? 'Редактировать сотрудника' : 'Создать сотрудника' }}</h2>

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
            <label class="form-label" for="email">
                Email
            </label>
            <input type="email" 
                   wire:model="email" 
                   id="email"
                   class="form-control">
            @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">
                Пароль {{ $user_id ? '(оставьте пустым, чтобы не менять)' : '' }}
            </label>
            <input type="password" 
                   wire:model="password" 
                   id="password"
                   class="form-control">
            @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="position_id">
                Должность
            </label>
            <select wire:model="position_id" 
                    id="position_id"
                    class="form-select">
                <option value="">Выберите должность</option>
                @foreach($positions as $position)
                    <option value="{{ $position->id }}">{{ $position->name }}</option>
                @endforeach
            </select>
            @error('position_id') <span class="text-danger small">{{ $message }}</span> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Сохранить
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                Отмена
            </a>
        </div>
    </form>
</div>

