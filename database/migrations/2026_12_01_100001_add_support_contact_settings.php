<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = [
            ['support.phone', '', 'Customer support phone number shown in the app (empty = hidden)'],
            ['support.whatsapp', '', 'Customer support WhatsApp number shown in the app, e.g. 923001234567 (empty = hidden)'],
            ['support.email', '', 'Customer support email shown in the app'],
            ['support.hours', '', 'Support hours shown in the app, e.g. Daily 08:00–23:00'],
        ];
        foreach ($rows as [$key, $value, $desc]) {
            if (! DB::table('system_settings')->where('key', $key)->exists()) {
                DB::table('system_settings')->insert(['key' => $key, 'value' => json_encode($value), 'group' => 'support', 'type' => 'string', 'description' => $desc, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
        Cache::forget('system_settings');
    }

    public function down(): void
    {
        DB::table('system_settings')->where('group', 'support')->whereIn('key', ['support.phone', 'support.whatsapp', 'support.email', 'support.hours'])->delete();
    }
};
