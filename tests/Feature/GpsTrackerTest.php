<?php

namespace Tests\Feature;

use App\Models\GpsLocation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GpsTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracker_page_is_accessible(): void
    {
        $this->get(route('gps-tracker.index'))
            ->assertOk()
            ->assertSee('Tracker lokasi HP tanpa ESP.');
    }

    public function test_browser_route_can_store_location(): void
    {
        $response = $this->postJson(route('gps-tracker.locations.store'), [
            'device_name' => 'HP Tugas',
            'latitude' => -5.147665,
            'longitude' => 119.432732,
            'accuracy' => 7.5,
            'source' => 'browser-geolocation',
        ]);

        $response->assertCreated()
            ->assertJsonPath('location.device_name', 'HP Tugas');

        $this->assertDatabaseHas('gps_locations', [
            'device_name' => 'HP Tugas',
            'source' => 'browser-geolocation',
        ]);
    }

    public function test_api_route_requires_valid_tracker_token(): void
    {
        config(['services.gps_tracker.token' => 'secret-tracker-token']);

        $this->postJson(route('api.gps-tracker.locations.store'), [
            'latitude' => -5.147665,
            'longitude' => 119.432732,
        ])->assertUnauthorized();

        $this->withHeaders([
            'X-Tracker-Token' => 'secret-tracker-token',
        ])->postJson(route('api.gps-tracker.locations.store'), [
            'device_name' => 'HP API',
            'latitude' => -5.147665,
            'longitude' => 119.432732,
            'tracked_at' => '2026-04-08 12:00:00',
        ])->assertCreated()
            ->assertJsonPath('location.device_name', 'HP API');

        $this->assertEquals(1, GpsLocation::query()->count());
    }
}
