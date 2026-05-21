<?php

namespace App\Http\Controllers;

use App\Models\GpsLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class GpsTrackerController extends Controller
{
    public function index(): View
    {
        $recentLocations = $this->recentLocations();

        return view('gps-tracker.index', [
            'latestLocation' => $recentLocations->last(),
            'mapPoints' => $recentLocations,
            'trackerTokenHeader' => 'X-Tracker-Token',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $location = $this->createLocation($request);

        return response()->json([
            'message' => 'Lokasi berhasil disimpan.',
            'location' => $this->transformLocation($location),
        ], 201);
    }

    public function storeFromApi(Request $request): JsonResponse
    {
        $expectedToken = (string) config('services.gps_tracker.token');
        $providedToken = (string) $request->header('X-Tracker-Token', '');

        if ($expectedToken === '' || ! hash_equals($expectedToken, $providedToken)) {
            return response()->json([
                'message' => 'Token tracker tidak valid.',
            ], 401);
        }

        $location = $this->createLocation($request);

        return response()->json([
            'message' => 'Lokasi dari HP berhasil diterima.',
            'location' => $this->transformLocation($location),
        ], 201);
    }

    public function latest(): JsonResponse
    {
        $recentLocations = $this->recentLocations();

        return response()->json([
            'latest' => $recentLocations->last(),
            'locations' => $recentLocations,
        ]);
    }

    protected function createLocation(Request $request): GpsLocation
    {
        $validated = $request->validate([
            'device_name' => ['nullable', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'speed' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'battery_level' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tracked_at' => ['nullable', 'date'],
            'source' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['tracked_at'] = $validated['tracked_at'] ?? now();
        $validated['source'] = $validated['source'] ?? 'smartphone';

        return GpsLocation::query()->create($validated);
    }

    protected function recentLocations(): Collection
    {
        return GpsLocation::query()
            ->latest('tracked_at')
            ->limit(50)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (GpsLocation $location) => $this->transformLocation($location));
    }

    protected function transformLocation(GpsLocation $location): array
    {
        return [
            'id' => $location->id,
            'device_name' => $location->device_name ?: 'HP Saya',
            'latitude' => (float) $location->latitude,
            'longitude' => (float) $location->longitude,
            'accuracy' => $location->accuracy,
            'speed' => $location->speed,
            'battery_level' => $location->battery_level,
            'source' => $location->source,
            'notes' => $location->notes,
            'tracked_at' => optional($location->tracked_at)->format('Y-m-d H:i:s'),
        ];
    }
}
