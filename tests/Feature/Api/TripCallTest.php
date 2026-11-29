<?php

namespace Tests\Feature\Api;

use App\Services\Calls\AgoraTokenBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsFemaleRiderWorld;
use Tests\TestCase;

class TripCallTest extends TestCase
{
    use BuildsFemaleRiderWorld, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bootWorld();
        config(['services.agora.app_id' => str_repeat('a', 32), 'services.agora.app_certificate' => str_repeat('b', 32)]);
    }

    public function test_token_format_is_access_token_2(): void
    {
        $token = (new AgoraTokenBuilder(str_repeat('a', 32), str_repeat('b', 32)))->rtcToken('trip_x', 42, 600, 1700000000, 1234);
        $this->assertStringStartsWith('007', $token);
        $raw = zlib_decode(base64_decode(substr($token, 3)));
        $sigLen = unpack('v', substr($raw, 0, 2))[1];
        $this->assertSame(32, $sigLen);
        $info = substr($raw, 2 + $sigLen);
        $this->assertSame(str_repeat('a', 32), substr($info, 2, 32));
        $this->assertStringContainsString('trip_x', $info);
        $this->assertStringEndsWith("\x02\x0042", $info);
    }

    public function test_rider_calls_driver_who_answers_then_hangs_up(): void
    {
        $customer = $this->makeUser();
        $driver = $this->makeDriver();
        [, $tripId] = $this->assignedTrip($customer, $driver);

        $this->actingAs($customer, 'sanctum')->postJson("/api/v1/trips/{$tripId}/call")->assertCreated()
            ->assertJsonPath('data.channel', "trip_{$tripId}")->assertJsonPath('data.uid', $customer->id)
            ->assertJsonPath('data.call.status', 'ringing');
        $this->actingAs($driver, 'sanctum')->getJson("/api/v1/trips/{$tripId}")->assertJsonPath('data.call.from', 'customer')->assertJsonPath('data.calls_enabled', true);
        $this->assertDatabaseHas('notifications', ['user_id' => $driver->id, 'type' => 'trip.call']);

        $this->actingAs($driver, 'sanctum')->postJson("/api/v1/trips/{$tripId}/call/answer")->assertOk()->assertJsonPath('data.call.status', 'active');
        $this->actingAs($driver, 'sanctum')->postJson("/api/v1/trips/{$tripId}/call/end")->assertOk();
        $this->actingAs($customer, 'sanctum')->getJson("/api/v1/trips/{$tripId}")->assertJsonPath('data.call', null);
        $this->actingAs($driver, 'sanctum')->postJson("/api/v1/trips/{$tripId}/call/answer")->assertStatus(409);

        // Outsiders cannot call
        $this->actingAs($this->makeUser(), 'sanctum')->postJson("/api/v1/trips/{$tripId}/call")->assertStatus(404);
    }

    public function test_calls_disabled_without_agora_keys(): void
    {
        config(['services.agora.app_certificate' => null]);
        $customer = $this->makeUser();
        $driver = $this->makeDriver();
        [, $tripId] = $this->assignedTrip($customer, $driver);
        $this->actingAs($customer, 'sanctum')->postJson("/api/v1/trips/{$tripId}/call")->assertStatus(503)->assertJsonPath('error.code', 'calls_disabled');
    }
}
