<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drivers = [
            ['name' => 'Петров Петр Петрович', 'phone' => '+7 (999) 123-45-67'],
            ['name' => 'Иванов Иван Иванович', 'phone' => '+7 (999) 234-56-78'],
            ['name' => 'Сидоров Сидор Сидорович', 'phone' => '+7 (999) 345-67-89'],
            ['name' => 'Кузнецов Кузьма Кузьмич', 'phone' => '+7 (999) 456-78-90'],
            ['name' => 'Смирнов Семен Семенович', 'phone' => '+7 (999) 567-89-01'],
            ['name' => 'Волков Владимир Владимирович', 'phone' => '+7 (999) 678-90-12'],
        ];

        foreach ($drivers as $driver) {
            Driver::create($driver);
        }
    }
}
