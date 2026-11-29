<?php

namespace App\Services\Calls;

use App\Events\RealtimeEvent;
use App\Exceptions\BusinessRuleException;
use App\Models\AuditLog;
use App\Models\Trip;
use App\Models\User;
use App\Services\Notifications\NotificationService;
use Illuminate\Support\Facades\Cache;

/**
 * In-app voice calls between a trip's rider and driver (Agora RTC). Phone numbers are never
 * shared: both join a private channel for the trip. Call state lives in the cache and is
 * exposed on the trip resource so polling clients notice an incoming call.
 */
class TripCallService
{
    public const RING_SECONDS = 45;

    public function __construct(private NotificationService $notifications) {}

    public function enabled(): bool
    {
        return filled(config('services.agora.app_id')) && filled(config('services.agora.app_certificate'));
    }

    private function key(Trip $trip): string
    {
        return "trip_call:{$trip->id}";
    }

    /** @return array{id: string, from: string, status: string, started_at: string}|null */
    public function current(Trip $trip): ?array
    {
        $call = Cache::get($this->key($trip));
        if ($call && $call['status'] === 'ringing' && now()->diffInSeconds($call['started_at'], true) > self::RING_SECONDS) {
            Cache::forget($this->key($trip));

            return null;
        }

        return $call ?: null;
    }

    private function assertCanCall(User $user, Trip $trip): string
    {
        $role = $trip->roleOf($user);
        if ($role === null) {
            throw new BusinessRuleException('Trip not found.', 'not_found', 404);
        }
        if (! $trip->status->isActive()) {
            throw new BusinessRuleException('Calls are only available during an active trip.', 'call_unavailable', 409);
        }
        if (! $this->enabled()) {
            throw new BusinessRuleException('In-app calling is not available yet.', 'calls_disabled', 503);
        }

        return $role;
    }

    /** @return array<string, mixed> */
    private function joinPayload(User $user, Trip $trip, array $call): array
    {
        $channel = 'trip_'.$trip->uuid;
        $builder = new AgoraTokenBuilder(config('services.agora.app_id'), config('services.agora.app_certificate'));

        return [
            'call' => $call,
            'app_id' => config('services.agora.app_id'),
            'channel' => $channel,
            'uid' => $user->id,
            'token' => $builder->rtcToken($channel, $user->id, 3600),
        ];
    }

    public function start(User $user, Trip $trip): array
    {
        $role = $this->assertCanCall($user, $trip);
        $existing = $this->current($trip);
        if ($existing && $existing['from'] !== $role) {
            // The other person is already calling – just answer.
            return $this->answer($user, $trip);
        }
        $call = ['id' => (string) str()->uuid(), 'from' => $role, 'status' => 'ringing', 'started_at' => now()->toIso8601String()];
        Cache::put($this->key($trip), $call, now()->addMinutes(65));

        $other = $role === 'customer' ? $trip->driver : $trip->customer;
        $name = str($user->name)->before(' ')->toString();
        $this->notifications->send($other, 'trip.call', 'Incoming call', "{$name} is calling you on FemaleRider", [
            'trip_id' => $trip->uuid, 'screen' => 'trip_call', 'call_id' => $call['id'],
        ]);
        RealtimeEvent::send(["user.{$other->id}", "trip.{$trip->uuid}"], 'call.incoming', ['trip_id' => $trip->uuid, 'call' => $call]);
        AuditLog::record('trip.call_started', $trip, [], [], ['from' => $role], $user);

        return $this->joinPayload($user, $trip, $call);
    }

    public function answer(User $user, Trip $trip): array
    {
        $role = $this->assertCanCall($user, $trip);
        $call = $this->current($trip);
        if (! $call || $call['from'] === $role) {
            throw new BusinessRuleException('This call has ended.', 'call_ended', 409);
        }
        $call['status'] = 'active';
        Cache::put($this->key($trip), $call, now()->addMinutes(65));
        $caller = $call['from'] === 'customer' ? $trip->customer : $trip->driver;
        RealtimeEvent::send(["user.{$caller->id}", "trip.{$trip->uuid}"], 'call.answered', ['trip_id' => $trip->uuid, 'call' => $call]);

        return $this->joinPayload($user, $trip, $call);
    }

    public function end(User $user, Trip $trip): void
    {
        $role = $trip->roleOf($user);
        if ($role === null) {
            throw new BusinessRuleException('Trip not found.', 'not_found', 404);
        }
        $call = $this->current($trip);
        Cache::forget($this->key($trip));
        if ($call) {
            $other = $role === 'customer' ? $trip->driver : $trip->customer;
            RealtimeEvent::send(["user.{$other->id}", "trip.{$trip->uuid}"], 'call.ended', ['trip_id' => $trip->uuid, 'call_id' => $call['id']]);
            if ($call['status'] === 'ringing' && $call['from'] === $role) {
                $this->notifications->send($other, 'trip.call_missed', 'Missed call', str($user->name)->before(' ')->toString().' tried to call you.', ['trip_id' => $trip->uuid, 'screen' => 'trip_chat'], false);
            }
        }
    }
}
