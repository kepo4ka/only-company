<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $cars = Car::where('status', 'available')->get();

        if ($users->isEmpty() || $cars->isEmpty()) {
            return;
        }

        $trips = [];

        for ($i = 1; $i <= 30; $i++) {
            $trips[] = [
                'user_id' => $users->random()->id,
                'car_id' => $cars->random()->id,
                'start_time' => now()->subDays(rand(1, 60))->setTime(rand(8, 12), rand(0, 59)),
                'end_time' => now()->subDays(rand(1, 60))->setTime(rand(14, 18), rand(0, 59)),
                'status' => 'completed',
            ];
        }

        for ($i = 1; $i <= 8; $i++) {
            $trips[] = [
                'user_id' => $users->random()->id,
                'car_id' => $cars->random()->id,
                'start_time' => now()->subDays(rand(1, 20))->setTime(rand(8, 12), rand(0, 59)),
                'end_time' => now()->subDays(rand(1, 20))->setTime(rand(14, 18), rand(0, 59)),
                'status' => 'cancelled',
            ];
        }

        for ($i = 1; $i <= 20; $i++) {
            $startTime = now()->addDays(rand(1, 60))->setTime(rand(8, 12), rand(0, 59));
            $trips[] = [
                'user_id' => $users->random()->id,
                'car_id' => $cars->random()->id,
                'start_time' => $startTime,
                'end_time' => (clone $startTime)->addHours(rand(2, 6)),
                'status' => 'planned',
            ];
        }

        if ($users->count() > 0 && $cars->count() > 0) {
            $trips[] = [
                'user_id' => $users->random()->id,
                'car_id' => $cars->random()->id,
                'start_time' => now()->subHours(rand(1, 3)),
                'end_time' => now()->addHours(rand(2, 4)),
                'status' => 'active',
            ];
        }

        foreach ($trips as $trip) {
            Trip::create($trip);
        }
    }
}
