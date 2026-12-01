<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Veterinarian\NearbyVeterinariansRequest;
use App\Models\Veterinarian;
use Illuminate\Http\JsonResponse;

class VeterinarianController extends Controller
{
    public function nearby(NearbyVeterinariansRequest $request): JsonResponse
    {
        $lat = (float) $request->validated('lat');
        $lng = (float) $request->validated('lng');
        $radius = (float) ($request->validated('radius_km') ?? 25);

        $earthRadius = 6371;

        $items = Veterinarian::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select('*')
            ->selectRaw(
                '(? * acos(least(1, greatest(-1, cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))))) AS distance_km',
                [$earthRadius, $lat, $lng, $lat]
            )
            ->having('distance_km', '<=', $radius)
            ->orderBy('distance_km')
            ->limit(50)
            ->get();

        return response()->json($items);
    }
}
