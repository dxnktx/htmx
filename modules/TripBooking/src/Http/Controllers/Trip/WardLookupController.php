<?php

namespace Modules\TripBooking\src\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Models\Ward;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WardLookupController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'station_id' => ['required', 'integer', 'exists:stations,id'],
        ]);

        $wards = Ward::query()
            ->where('station_id', $validated['station_id'])
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($wards);
    }
}
