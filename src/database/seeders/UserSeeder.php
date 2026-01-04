<?php

namespace Database\Seeders;

use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = Position::all();

        $users = [
            [
                'name' => 'Иван Иванов',
                'email' => 'ivan@example.com',
                'password' => Hash::make('password'),
                'position_id' => $positions->where('name', 'Директор')->first()->id,
            ],
            [
                'name' => 'Петр Петров',
                'email' => 'petr@example.com',
                'password' => Hash::make('password'),
                'position_id' => $positions->where('name', 'Менеджер')->first()->id,
            ],
            [
                'name' => 'Сидор Сидоров',
                'email' => 'sidor@example.com',
                'password' => Hash::make('password'),
                'position_id' => $positions->where('name', 'Сотрудник')->first()->id,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
