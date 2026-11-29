<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\AuditLog;
use App\Models\StaffDeviceToken;
use App\Models\SupportTicket;
use App\Services\Auth\OtpService;
use App\Services\Support\SupportDesk;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Customer-support staff (CSR) in the mobile app: sign in with the email/password created by an
 * admin (+ emailed code), then work the ticket inbox in a chat view.
 */
class StaffController extends Controller
{
    public function __construct(private SupportDesk $desk, private OtpService $otp) {}

    /** POST /auth/staff/verify – step 2 of a staff login. */
    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
            'code' => ['required', 'string', 'digits:'.config('femalerider.otp.length')],
            'device_name' => ['nullable', 'string', 'max:120'],
        ]);
        $email = strtolower(trim($data['email']));
        $admin = AdminUser::query()->where('email', $email)->first();
        if (! SupportDesk::isAgent($admin)) {
            throw new BusinessRuleException('The code has expired. Please request a new one.', 'otp_expired', 422);
        }
        $this->otp->verify($email, $data['code'], 'staff_login');
        $admin->forceFill(['last_login_at' => now()])->save();
        $token = $admin->createToken('staff-app:'.substr($data['device_name'] ?? 'mobile', 0, 100), ['staff'], now()->addDays(30));
        AuditLog::record('staff.app_login', $admin, [], [], [], $admin);

        return ApiResponse::ok(['token' => $token->plainTextToken, 'token_type' => 'Bearer', 'staff' => $this->staffPayload($admin)], 'Signed in.');
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::ok($this->staffPayload($request->user()));
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return ApiResponse::ok(null, 'Signed out.');
    }

    public function registerDevice(Request $request): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'max:512'], 'platform' => ['nullable', 'in:android,ios,web']]);
        StaffDeviceToken::query()->updateOrCreate(['token_hash' => hash('sha256', $data['token'])], [
            'admin_user_id' => $request->user()->id, 'token' => $data['token'], 'platform' => $data['platform'] ?? 'android', 'last_seen_at' => now(),
        ]);

        return ApiResponse::ok(null, 'Device registered.');
    }

    public function removeDevice(Request $request): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'max:512']]);
        StaffDeviceToken::query()->where('admin_user_id', $request->user()->id)->where('token_hash', hash('sha256', $data['token']))->delete();

        return ApiResponse::ok(null, 'Device removed.');
    }

    /** GET /staff/tickets?box=open|mine|closed */
    public function tickets(Request $request): JsonResponse
    {
        $box = $request->query('box', 'open');
        $q = SupportTicket::query()->with(['user', 'assignee', 'latestMessage']);
        match ($box) {
            'mine' => $q->where('assigned_admin_id', $request->user()->id)->whereIn('status', SupportDesk::OPEN_STATUSES),
            'closed' => $q->whereIn('status', ['closed', 'resolved']),
            default => $q->whereIn('status', SupportDesk::OPEN_STATUSES),
        };
        $page = $q->orderByRaw("case when status = 'open' then 0 else 1 end")->latest('updated_at')->paginate(30);

        return ApiResponse::ok([
            'counts' => [
                'open' => SupportTicket::query()->whereIn('status', SupportDesk::OPEN_STATUSES)->count(),
                'unanswered' => SupportTicket::query()->where('status', 'open')->count(),
                'mine' => SupportTicket::query()->where('assigned_admin_id', $request->user()->id)->whereIn('status', SupportDesk::OPEN_STATUSES)->count(),
            ],
            'items' => collect($page->items())->map(fn (SupportTicket $t) => $this->ticketSummary($t))->values(),
            'has_more' => $page->hasMorePages(),
        ]);
    }

    public function show(Request $request, SupportTicket $ticket): JsonResponse
    {
        return ApiResponse::ok($this->ticketDetail($ticket));
    }

    public function reply(Request $request, SupportTicket $ticket): JsonResponse
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:3000'], 'internal' => ['nullable', 'boolean']]);
        $this->desk->reply($request->user(), $ticket, $data['message'], (bool) ($data['internal'] ?? false));

        return ApiResponse::ok($this->ticketDetail($ticket->fresh()), 'Reply sent.');
    }

    public function claim(Request $request, SupportTicket $ticket): JsonResponse
    {
        $this->desk->claim($request->user(), $ticket);

        return ApiResponse::ok($this->ticketDetail($ticket->fresh()), 'Assigned to you.');
    }

    public function close(Request $request, SupportTicket $ticket): JsonResponse
    {
        $data = $request->validate(['message' => ['nullable', 'string', 'max:3000']]);
        $this->desk->close($request->user(), $ticket, $data['message'] ?? null);

        return ApiResponse::ok($this->ticketDetail($ticket->fresh()), 'Ticket closed.');
    }

    public function reopen(Request $request, SupportTicket $ticket): JsonResponse
    {
        $this->desk->reopen($request->user(), $ticket);

        return ApiResponse::ok($this->ticketDetail($ticket->fresh()), 'Ticket reopened.');
    }

    private function staffPayload(AdminUser $a): array
    {
        return ['id' => $a->id, 'name' => $a->name, 'email' => $a->email, 'roles' => $a->getRoleNames()->values()];
    }

    private function ticketSummary(SupportTicket $t): array
    {
        $last = $t->latestMessage;

        return [
            'id' => $t->reference,
            'subject' => $t->subject,
            'category' => $t->category,
            'priority' => $t->priority,
            'status' => $t->status,
            'from' => ['name' => $t->user?->name, 'role' => $t->user?->active_mode === 'driver' ? 'driver' : 'rider'],
            'assignee' => $t->assignee?->name,
            'last_message' => $last ? ['body' => str($last->body)->limit(90)->toString(), 'from' => $last->sender_type === 'admin' ? 'support' : 'user', 'at' => $last->created_at?->toIso8601String()] : null,
            'waiting_for_support' => $t->status === 'open',
            'updated_at' => $t->updated_at?->toIso8601String(),
        ];
    }

    private function ticketDetail(SupportTicket $t): array
    {
        $t->load(['user', 'assignee', 'trip', 'messages']);
        $agents = AdminUser::query()->whereIn('id', $t->messages->where('sender_type', 'admin')->pluck('sender_id'))->pluck('name', 'id');

        return $this->ticketSummary($t) + [
            'user' => ['name' => $t->user?->name, 'phone' => $t->user?->phone, 'email' => $t->user?->email, 'mode' => $t->user?->active_mode],
            'trip_id' => $t->trip?->uuid,
            'created_at' => $t->created_at?->toIso8601String(),
            'closed_at' => $t->closed_at?->toIso8601String(),
            'messages' => $t->messages->map(fn ($m) => [
                'id' => $m->id,
                'from' => $m->sender_type === 'admin' ? 'support' : 'user',
                'agent' => $m->sender_type === 'admin' ? ($agents[$m->sender_id] ?? 'Support') : null,
                'internal' => (bool) $m->is_internal,
                'body' => $m->body,
                'created_at' => $m->created_at?->toIso8601String(),
            ])->values(),
        ];
    }
}
