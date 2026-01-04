<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AvailableCarsRequest;
use App\Http\Resources\CarResource;
use App\Models\Car;
use Illuminate\Http\JsonResponse;

class CarController extends Controller
{
    /**
     * Get available cars for the authenticated user.
     *
     * Returns list of cars that:
     * - Have status 'available'
     * - Belong to comfort categories available for user's position
     * - Are not booked by other users for the specified time period
     *
     * @param AvailableCarsRequest $request
     * @return JsonResponse
     */
    public function available(AvailableCarsRequest $request): JsonResponse
    {
        $user = $request->user();
        $start_time = $request->input('start_time');
        $end_time = $request->input('end_time');
        $car_model_id = $request->input('car_model_id');
        $comfort_category_id = $request->input('comfort_category_id');
        $per_page = $request->input('per_page', 15);

        // Get available comfort category IDs for user's position
        $user->load('position.comfortCategories');
        $available_comfort_category_ids = $user->position
            ? $user->position->comfortCategories->pluck('id')->toArray()
            : [];

        if (empty($available_comfort_category_ids)) {
            return response()->json([
                'data' => [],
                'meta' => [
                    'current_page' => 1,
                    'per_page' => $per_page,
                    'total' => 0,
                    'last_page' => 1,
                ],
            ]);
        }

        // Build query for available cars
        $query = Car::where('status', 'available')
            ->whereHas('carModel.comfortCategory', function ($q) use ($available_comfort_category_ids) {
                $q->whereIn('id', $available_comfort_category_ids);
            })
            ->whereDoesntHave('trips', function ($q) use ($start_time, $end_time) {
                $q->whereIn('status', ['planned', 'active'])
                    ->where(function ($subQ) use ($start_time, $end_time) {
                        // Check if new trip overlaps with existing trips
                        // Overlap occurs if: (new_start < existing_end) AND (new_end > existing_start)
                        $subQ->where(function ($innerQ) use ($start_time, $end_time) {
                            $innerQ->where('start_time', '<', $end_time)
                                ->where('end_time', '>', $start_time);
                        });
                    });
            })
            ->with(['carModel.comfortCategory', 'driver']);

        // Apply filters
        if ($car_model_id) {
            $query->where('car_model_id', $car_model_id);
        }

        if ($comfort_category_id) {
            $query->whereHas('carModel', function ($q) use ($comfort_category_id) {
                $q->where('comfort_category_id', $comfort_category_id);
            });
        }

        // Paginate results
        $cars = $query->paginate($per_page);

        return response()->json([
            'data' => CarResource::collection($cars->items()),
            'meta' => [
                'current_page' => $cars->currentPage(),
                'per_page' => $cars->perPage(),
                'total' => $cars->total(),
                'last_page' => $cars->lastPage(),
            ],
        ]);
    }
}
