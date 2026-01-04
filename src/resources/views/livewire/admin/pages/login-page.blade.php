<div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="bg-white p-4 rounded w-100" style="max-width: 400px;">
        <h1 class="h3 mb-4 text-center">Вход в админ-панель</h1>

        <form wire:submit="login">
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

            <div class="mb-4">
                <label class="form-label" for="password">
                    Пароль
                </label>
                <input type="password" 
                       wire:model="password" 
                       id="password"
                       class="form-control">
                @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Войти
            </button>
        </form>
    </div>
</div>

