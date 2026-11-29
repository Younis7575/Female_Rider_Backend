<?php

namespace App\Services\Support;

use App\Exceptions\BusinessRuleException;
use App\Models\AdminUser;
use App\Models\AuditLog;
use App\Models\StaffDeviceToken;
use App\Models\SupportTicket;
use App\Services\Notifications\FcmService;
use App\Services\Notifications\NotificationService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Customer-support desk: CSR replies / closes tickets and every active CSR is alerted when a
 * rider or driver opens a ticket or writes back.
 */
class SupportDesk
{
    public const OPEN_STATUSES = ['open', 'pending', 'awaiting_user'];

    public function __construct(private NotificationService $notifications, private FcmService $fcm) {}

    public static function isAgent(?AdminUser $admin): bool
    {
        return $admin !== null && $admin->is_active && $admin->hasPermissionTo('support.manage', 'admin');
    }

    /** @return Collection<int, AdminUser> */
    public function agents(): Collection
    {
        return AdminUser::query()->where('is_active', true)->get()->filter(fn (AdminUser $a) => self::isAgent($a))->values();
    }

    /** Push "new ticket" / "customer replied" to every CSR's phone. */
    public function alertAgents(SupportTicket $ticket, string $title, string $body): int
    {
        $ids = $this->agents()->pluck('id');
        $sent = 0;
        foreach (StaffDeviceToken::query()->whereIn('admin_user_id', $ids)->get() as $device) {
            try {
                $res = $this->fcm->sendToToken($device->token, $title, $body, ['screen' => 'staff_ticket', 'ticket_id' => $ticket->reference], 'femalerider_default', 'ticket-'.$ticket->reference);
                if ($res['invalid_token'] ?? false) {
                    $device->delete();
                } elseif ($res['ok'] ?? false) {
                    $sent++;
                }
            } catch (\Throwable $e) {
                Log::warning('Staff push failed', ['error' => $e->getMessage()]);
            }
        }

        return $sent;
    }

    public function reply(AdminUser $agent, SupportTicket $ticket, string $body, bool $internal = false): SupportTicket
    {
        if ($ticket->status === 'closed') {
            throw new BusinessRuleException('This ticket is closed. Reopen it to reply.', 'ticket_closed', 409);
        }
        $ticket->messages()->create(['sender_type' => 'admin', 'sender_id' => $agent->id, 'body' => trim($body), 'is_internal' => $internal]);
        $ticket->forceFill([
            'status' => $internal ? $ticket->status : 'awaiting_user',
            'assigned_admin_id' => $ticket->assigned_admin_id ?? $agent->id,
        ])->save();
        $ticket->touch();
        if (! $internal) {
            $this->notifications->send($ticket->user, 'support.reply', 'Support replied', str($body)->limit(100)->toString(), ['ticket_id' => $ticket->reference, 'screen' => 'support_ticket']);
        }

        return $ticket;
    }

    public function claim(AdminUser $agent, SupportTicket $ticket): SupportTicket
    {
        $ticket->forceFill(['assigned_admin_id' => $agent->id])->save();
        AuditLog::record('support.claimed', $ticket, [], [], [], $agent);

        return $ticket;
    }

    public function close(AdminUser $agent, SupportTicket $ticket, ?string $note = null): SupportTicket
    {
        if ($note) {
            $ticket->messages()->create(['sender_type' => 'admin', 'sender_id' => $agent->id, 'body' => trim($note), 'is_internal' => false]);
        }
        $ticket->forceFill([
            'status' => 'closed', 'closed_at' => now(), 'closed_by_admin_id' => $agent->id,
            'resolved_at' => $ticket->resolved_at ?? now(), 'assigned_admin_id' => $ticket->assigned_admin_id ?? $agent->id,
        ])->save();
        AuditLog::record('support.closed', $ticket, [], [], [], $agent);
        $this->notifications->send($ticket->user, 'support.closed', 'Ticket closed', "Your ticket {$ticket->reference} has been resolved and closed. Open a new one any time.", ['ticket_id' => $ticket->reference, 'screen' => 'support_ticket']);

        return $ticket;
    }

    public function reopen(AdminUser $agent, SupportTicket $ticket): SupportTicket
    {
        $ticket->forceFill(['status' => 'open', 'closed_at' => null, 'closed_by_admin_id' => null, 'resolved_at' => null])->save();
        AuditLog::record('support.reopened', $ticket, [], [], [], $agent);

        return $ticket;
    }
}
