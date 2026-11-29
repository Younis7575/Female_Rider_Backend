<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = [
            ['driver.free_commission_rides', 5, 'driver', 'integer', 'Number of first completed rides a new driver keeps 100% of the fare (no commission)'],
            ['rides.curfew_enabled', true, 'rides', 'boolean', 'Block new rides at night (trips already assigned can finish)'],
            ['rides.curfew_start', '22:00', 'rides', 'string', 'Night curfew start (HH:MM, Pakistan time)'],
            ['rides.curfew_end', '06:00', 'rides', 'string', 'Night curfew end (HH:MM, Pakistan time)'],
        ];
        foreach ($rows as [$key, $value, $group, $type, $desc]) {
            if (! DB::table('system_settings')->where('key', $key)->exists()) {
                DB::table('system_settings')->insert([
                    'key' => $key, 'value' => json_encode($value), 'group' => $group, 'type' => $type,
                    'description' => $desc, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
        Cache::forget('system_settings');
    }

    public function down(): void
    {
        DB::table('system_settings')->whereIn('key', ['driver.free_commission_rides', 'rides.curfew_enabled', 'rides.curfew_start', 'rides.curfew_end'])->delete();
    }
};
