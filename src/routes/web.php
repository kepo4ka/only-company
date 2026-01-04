<?php

use App\Http\Controllers\Admin\LogoutController;
use App\Livewire\Admin\Pages\CarFormPage;
use App\Livewire\Admin\Pages\CarModelFormPage;
use App\Livewire\Admin\Pages\CarModelsPage;
use App\Livewire\Admin\Pages\CarsPage;
use App\Livewire\Admin\Pages\ComfortCategoryFormPage;
use App\Livewire\Admin\Pages\ComfortCategoriesPage;
use App\Livewire\Admin\Pages\DashboardPage;
use App\Livewire\Admin\Pages\DriverFormPage;
use App\Livewire\Admin\Pages\DriversPage;
use App\Livewire\Admin\Pages\LoginPage;
use App\Livewire\Admin\Pages\PositionFormPage;
use App\Livewire\Admin\Pages\PositionsPage;
use App\Livewire\Admin\Pages\TripFormPage;
use App\Livewire\Admin\Pages\TripsPage;
use App\Livewire\Admin\Pages\UserFormPage;
use App\Livewire\Admin\Pages\UsersPage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Login
    Route::get('/login', LoginPage::class)->name('login')->middleware('guest');
    Route::post('/logout', LogoutController::class)->name('logout');

    // Protected routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', DashboardPage::class)->name('dashboard');

        // Comfort Categories
        Route::prefix('comfort-categories')->name('comfort-categories.')->group(function () {
            Route::get('/', ComfortCategoriesPage::class)->name('index');
            Route::get('/create', ComfortCategoryFormPage::class)->name('create');
            Route::get('/{id}/edit', ComfortCategoryFormPage::class)->name('edit');
        });

        // Positions
        Route::prefix('positions')->name('positions.')->group(function () {
            Route::get('/', PositionsPage::class)->name('index');
            Route::get('/create', PositionFormPage::class)->name('create');
            Route::get('/{id}/edit', PositionFormPage::class)->name('edit');
        });

        // Car Models
        Route::prefix('car-models')->name('car-models.')->group(function () {
            Route::get('/', CarModelsPage::class)->name('index');
            Route::get('/create', CarModelFormPage::class)->name('create');
            Route::get('/{id}/edit', CarModelFormPage::class)->name('edit');
        });

        // Drivers
        Route::prefix('drivers')->name('drivers.')->group(function () {
            Route::get('/', DriversPage::class)->name('index');
            Route::get('/create', DriverFormPage::class)->name('create');
            Route::get('/{id}/edit', DriverFormPage::class)->name('edit');
        });

        // Cars
        Route::prefix('cars')->name('cars.')->group(function () {
            Route::get('/', CarsPage::class)->name('index');
            Route::get('/create', CarFormPage::class)->name('create');
            Route::get('/{id}/edit', CarFormPage::class)->name('edit');
        });

        // Users
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', UsersPage::class)->name('index');
            Route::get('/create', UserFormPage::class)->name('create');
            Route::get('/{id}/edit', UserFormPage::class)->name('edit');
        });

        // Trips
        Route::prefix('trips')->name('trips.')->group(function () {
            Route::get('/', TripsPage::class)->name('index');
            Route::get('/create', TripFormPage::class)->name('create');
            Route::get('/{id}/edit', TripFormPage::class)->name('edit');
        });
    });
});
