<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_device_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_user_id')->constrained('admin_users')->cascadeOnDelete();
            $table->string('token', 512);
            $table->string('token_hash', 64)->unique();
            $table->string('platform', 10)->default('android');
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->timestamp('closed_at')->nullable()->after('resolved_at');
            $table->foreignId('closed_by_admin_id')->nullable()->after('closed_at')->constrained('admin_users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('closed_by_admin_id');
            $table->dropColumn('closed_at');
        });
        Schema::dropIfExists('staff_device_tokens');
    }
};
