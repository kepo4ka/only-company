<?php

namespace Database\Seeders;

use App\Models\CarModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = [
            ['name' => 'S-Class', 'brand' => 'Mercedes-Benz', 'comfort_category_id' => 1],
            ['name' => '7 Series', 'brand' => 'BMW', 'comfort_category_id' => 1],
            ['name' => 'E-Class', 'brand' => 'Mercedes-Benz', 'comfort_category_id' => 2],
            ['name' => '5 Series', 'brand' => 'BMW', 'comfort_category_id' => 2],
            ['name' => 'Camry', 'brand' => 'Toyota', 'comfort_category_id' => 3],
            ['name' => 'Accord', 'brand' => 'Honda', 'comfort_category_id' => 3],
            ['name' => 'Corolla', 'brand' => 'Toyota', 'comfort_category_id' => 4],
            ['name' => 'Civic', 'brand' => 'Honda', 'comfort_category_id' => 4],
        ];

        foreach ($models as $model) {
            CarModel::create($model);
        }
    }
}
