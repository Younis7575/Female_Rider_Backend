<?php

namespace App\Services\Rides;

use App\Exceptions\BusinessRuleException;
use App\Models\SystemSetting;
use Illuminate\Support\Carbon;

/**
 * Night-time safety curfew: from 22:00 to 06:00 (Pakistan time) no new rides can be
 * requested or accepted. Trips already assigned before the curfew can be completed.
 */
class RideCurfew
{
    public function enabled(): bool
    {
        return (bool) config('femalerider.curfew.enabled', true)
            && (bool) SystemSetting::get('rides.curfew_enabled', true);
    }

    public function start(): string
    {
        return (string) SystemSetting::get('rides.curfew_start', '22:00');
    }

    public function end(): string
    {
        return (string) SystemSetting::get('rides.curfew_end', '06:00');
    }

    public function active(?Carbon $at = null): bool
    {
        if (! $this->enabled()) {
            return false;
        }
        $now = ($at ?? now())->copy()->setTimezone(config('femalerider.curfew.timezone', 'Asia/Karachi'))->format('H:i');
        [$s, $e] = [$this->start(), $this->end()];

        return $s <= $e ? ($now >= $s && $now < $e) : ($now >= $s || $now < $e);
    }

    public function message(): string
    {
        $fmt = fn (string $t) => Carbon::createFromFormat('H:i', $t)->format('g A');

        return 'For your safety, new rides are not available between '.$fmt($this->start()).' and '.$fmt($this->end()).'. Please try again after '.$fmt($this->end()).'.';
    }

    public function assertOpen(): void
    {
        if ($this->active()) {
            throw new BusinessRuleException($this->message(), 'night_curfew', 403);
        }
    }

    /** @return array{enabled: bool, active: bool, start: string, end: string, message: string} */
    public function toArray(): array
    {
        return ['enabled' => $this->enabled(), 'active' => $this->active(), 'start' => $this->start(), 'end' => $this->end(), 'message' => $this->message()];
    }
}
