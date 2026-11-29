<?php

namespace Tests\Feature\Api;

use App\Models\Trip;
use App\Services\Finance\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\BuildsFemaleRiderWorld;
use Tests\TestCase;

class SafetyRulesTest extends TestCase
{
    use BuildsFemaleRiderWorld, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bootWorld();
    }

    private function completeTrip(string $tripId, $driver): array
    {
        $trip = Trip::query()->where('uuid', $tripId)->firstOrFail();
        $this->actingAs($driver, 'sanctum')->postJson("/api/v1/trips/{$tripId}/en-route")->assertOk();
        $this->actingAs($driver, 'sanctum')->postJson("/api/v1/trips/{$tripId}/arrive")->assertOk();
        $this->actingAs($driver, 'sanctum')->postJson("/api/v1/trips/{$tripId}/start", ['pin' => $trip->pickup_pin])->assertOk();

        return $this->actingAs($driver, 'sanctum')->postJson("/api/v1/trips/{$tripId}/complete")->assertOk()->json('data');
    }

    public function test_first_five_rides_are_commission_free(): void
    {
        $customer = $this->makeUser();
        $driver = $this->makeDriver();
        $driver->driverProfile->forceFill(['completed_trips' => 4])->save();

        [, $tripId] = $this->assignedTrip($customer, $driver);
        $data = $this->completeTrip($tripId, $driver);
        $this->assertEquals(0, $data['commission_amount']);
        $this->assertEquals($data['final_fare'], $data['driver_earning']);
        $this->actingAs($driver, 'sanctum')->postJson("/api/v1/trips/{$tripId}/cash-collected")->assertOk();
        $this->assertTrue(app(LedgerService::class)->isBalanced());

        // 6th ride: normal commission
        [, $tripId2] = $this->assignedTrip($customer, $driver);
        $this->assertGreaterThan(0, $this->completeTrip($tripId2, $driver)['commission_amount']);
    }

    public function test_no_new_rides_during_night_curfew_but_assigned_trips_finish(): void
    {
        config(['femalerider.curfew.enabled' => true]);
        $customer = $this->makeUser();
        $driver = $this->makeDriver();

        Carbon::setTestNow(Carbon::parse('2026-11-29 21:30', 'Asia/Karachi'));
        [, $tripId] = $this->assignedTrip($customer, $driver);
        $ride = $this->requestRide($this->makeUser());

        Carbon::setTestNow(Carbon::parse('2026-11-29 22:15', 'Asia/Karachi'));
        $this->actingAs($this->makeUser(), 'sanctum')->postJson('/api/v1/rides', $this->ridePayload())
            ->assertStatus(403)->assertJsonPath('error.code', 'night_curfew');
        $other = $this->makeDriver();
        $this->actingAs($other, 'sanctum')->postJson("/api/v1/driver/requests/{$ride->uuid}/offer", ['amount' => 650])
            ->assertStatus(403)->assertJsonPath('error.code', 'night_curfew');
        $this->getJson('/api/v1/config')->assertJsonPath('data.curfew.active', true);

        // The trip assigned before 10 PM can still be completed.
        $this->completeTrip($tripId, $driver);

        Carbon::setTestNow(Carbon::parse('2026-11-30 06:05', 'Asia/Karachi'));
        $this->requestRide($this->makeUser());
        Carbon::setTestNow();
    }
}
