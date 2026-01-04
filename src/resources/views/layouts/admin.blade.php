<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Админ-панель' }} - Управление автомобилями</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-light">
    <div class="min-vh-100 d-flex">
        <!-- Sidebar -->
        <aside class="sidebar bg-dark text-white d-flex flex-column position-fixed h-100">
            <div class="p-3">
                <h1 class="h5 mb-0">Админ-панель</h1>
            </div>
            <nav class="mt-2 flex-grow-1">
                <a href="{{ route('admin.dashboard') }}" class="d-block px-3 py-2 text-white text-decoration-none {{ request()->routeIs('admin.dashboard') ? 'bg-secondary' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.comfort-categories.index') }}" class="d-block px-3 py-2 text-white text-decoration-none {{ request()->routeIs('admin.comfort-categories.*') ? 'bg-secondary' : '' }}">
                    Категории комфорта
                </a>
                <a href="{{ route('admin.positions.index') }}" class="d-block px-3 py-2 text-white text-decoration-none {{ request()->routeIs('admin.positions.*') ? 'bg-secondary' : '' }}">
                    Должности
                </a>
                <a href="{{ route('admin.car-models.index') }}" class="d-block px-3 py-2 text-white text-decoration-none {{ request()->routeIs('admin.car-models.*') ? 'bg-secondary' : '' }}">
                    Модели автомобилей
                </a>
                <a href="{{ route('admin.drivers.index') }}" class="d-block px-3 py-2 text-white text-decoration-none {{ request()->routeIs('admin.drivers.*') ? 'bg-secondary' : '' }}">
                    Водители
                </a>
                <a href="{{ route('admin.cars.index') }}" class="d-block px-3 py-2 text-white text-decoration-none {{ request()->routeIs('admin.cars.*') ? 'bg-secondary' : '' }}">
                    Автомобили
                </a>
                <a href="{{ route('admin.users.index') }}" class="d-block px-3 py-2 text-white text-decoration-none {{ request()->routeIs('admin.users.*') ? 'bg-secondary' : '' }}">
                    Сотрудники
                </a>
                <a href="{{ route('admin.trips.index') }}" class="d-block px-3 py-2 text-white text-decoration-none {{ request()->routeIs('admin.trips.*') ? 'bg-secondary' : '' }}">
                    Поездки
                </a>
            </nav>
            <div class="p-3 border-top border-secondary">
                <div class="small">
                    <p class="mb-1">{{ auth()->user()->name }}</p>
                    <p class="text-muted small mb-2">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link text-danger p-0 small">Выход</button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content flex-grow-1 p-4">
            @livewire('admin.alert-component')

            {{ $slot }}
        </main>
    </div>
    @livewireScripts
</body>
</html>

