<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = [
            ['car_model_id' => 1, 'driver_id' => 1, 'license_plate' => 'А001АА777', 'status' => 'available'],
            ['car_model_id' => 2, 'driver_id' => 2, 'license_plate' => 'В002ВВ777', 'status' => 'available'],
            ['car_model_id' => 3, 'driver_id' => 3, 'license_plate' => 'С003СС777', 'status' => 'available'],
            ['car_model_id' => 4, 'driver_id' => 4, 'license_plate' => 'Д004ДД777', 'status' => 'available'],
            ['car_model_id' => 5, 'driver_id' => 5, 'license_plate' => 'Е005ЕЕ777', 'status' => 'available'],
            ['car_model_id' => 6, 'driver_id' => 6, 'license_plate' => 'Ж006ЖЖ777', 'status' => 'available'],
            ['car_model_id' => 7, 'driver_id' => 1, 'license_plate' => 'З007ЗЗ777', 'status' => 'available'],
            ['car_model_id' => 8, 'driver_id' => 2, 'license_plate' => 'И008ИИ777', 'status' => 'available'],
            ['car_model_id' => 1, 'driver_id' => 3, 'license_plate' => 'К009КК777', 'status' => 'unavailable'],
            ['car_model_id' => 3, 'driver_id' => 4, 'license_plate' => 'Л010ЛЛ777', 'status' => 'maintenance'],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
