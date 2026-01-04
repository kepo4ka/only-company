<?php

namespace Database\Seeders;

use App\Models\ComfortCategory;
use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            [
                'name' => 'Директор',
                'comfort_categories' => [1, 2], // Первая и Вторая
            ],
            [
                'name' => 'Менеджер',
                'comfort_categories' => [2, 3], // Вторая и Третья
            ],
            [
                'name' => 'Сотрудник',
                'comfort_categories' => [3, 4], // Третья и Четвертая
            ],
        ];

        foreach ($positions as $positionData) {
            $position = Position::create([
                'name' => $positionData['name'],
            ]);

            $comfortCategories = ComfortCategory::whereIn('id', $positionData['comfort_categories'])->get();
            $position->comfortCategories()->attach($comfortCategories);
        }
    }
}
