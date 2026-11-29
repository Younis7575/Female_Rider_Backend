<?php

namespace Tests\Feature\Api;

use App\Mail\OtpCodeMail;
use App\Models\AdminUser;
use App\Models\SupportTicket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\BuildsFemaleRiderWorld;
use Tests\TestCase;

class StaffSupportTest extends TestCase
{
    use BuildsFemaleRiderWorld, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bootWorld();
        Mail::fake();
    }

    private function staffToken(AdminUser $csr): string
    {
        $this->postJson('/api/v1/auth/login', ['login' => $csr->email, 'password' => 'Password!123456'])->assertOk()->assertJsonPath('data.purpose', 'staff_login');
        $code = null;
        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $m) use ($csr, &$code) {
            if ($m->hasTo($csr->email) && $m->purpose === 'staff_login') {
                $code = $m->code;
            }

            return true;
        });

        return $this->postJson('/api/v1/auth/staff/verify', ['email' => $csr->email, 'code' => $code])->assertOk()
            ->assertJsonPath('data.staff.email', $csr->email)->json('data.token');
    }

    public function test_csr_logs_in_from_app_replies_and_closes_ticket(): void
    {
        $csr = $this->makeAdmin('customer_support', false);
        $rider = $this->makeUser();
        $ref = $this->actingAs($rider, 'sanctum')->postJson('/api/v1/support/tickets', ['category' => 'payment', 'subject' => 'Charged twice', 'message' => 'I was charged twice for my ride.'])
            ->assertCreated()->json('data.reference');
        $this->app['auth']->forgetGuards();

        $token = $this->staffToken($csr);
        $h = ['Authorization' => "Bearer {$token}"];

        $this->getJson('/api/v1/staff/tickets', $h)->assertOk()->assertJsonPath('data.counts.unanswered', 1)->assertJsonPath('data.items.0.id', $ref);
        $this->postJson("/api/v1/staff/tickets/{$ref}/messages", ['message' => 'Sorry! We are refunding the extra amount.'], $h)
            ->assertOk()->assertJsonPath('data.status', 'awaiting_user')->assertJsonPath('data.assignee', $csr->name);
        $this->assertDatabaseHas('notifications', ['user_id' => $rider->id, 'type' => 'support.reply']);

        // Rider sees the reply and answers; ticket goes back to "open".
        $this->app['auth']->forgetGuards();
        $this->actingAs($rider, 'sanctum')->getJson("/api/v1/support/tickets/{$ref}")->assertJsonPath('data.messages.1.from', 'support');
        $this->actingAs($rider, 'sanctum')->postJson("/api/v1/support/tickets/{$ref}/messages", ['message' => 'Thank you!'])->assertOk();
        $this->assertSame('open', SupportTicket::query()->where('reference', $ref)->value('status'));
        $this->app['auth']->forgetGuards();

        $this->postJson("/api/v1/staff/tickets/{$ref}/close", ['message' => 'Refund done. Closing this ticket.'], $h)->assertOk()->assertJsonPath('data.status', 'closed');
        $this->postJson("/api/v1/staff/tickets/{$ref}/messages", ['message' => 'x'], $h)->assertStatus(409);
        $this->getJson('/api/v1/staff/tickets?box=closed', $h)->assertJsonPath('data.items.0.id', $ref);
        $this->assertDatabaseHas('notifications', ['user_id' => $rider->id, 'type' => 'support.closed']);
    }

    public function test_staff_tokens_cannot_use_rider_api_and_non_support_admins_cannot_log_in(): void
    {
        $csr = $this->makeAdmin('customer_support', false);
        $token = $this->staffToken($csr);
        $this->getJson('/api/v1/me', ['Authorization' => "Bearer {$token}"])->assertStatus(403);

        $finance = $this->makeAdmin('finance_manager', false);
        $this->postJson('/api/v1/auth/login', ['login' => $finance->email, 'password' => 'Password!123456'])->assertStatus(422);

        $this->app['auth']->forgetGuards();
        $rider = $this->makeUser();
        $this->actingAs($rider, 'sanctum')->getJson('/api/v1/staff/tickets')->assertStatus(403);
    }
}
