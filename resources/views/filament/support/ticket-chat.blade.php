@php
    /** @var \App\Models\SupportTicket $record */
    $record = $getRecord();
    $messages = $record->messages()->get();
    $agents = \App\Models\AdminUser::query()->whereIn('id', $messages->where('sender_type', 'admin')->pluck('sender_id'))->pluck('name', 'id');
@endphp
<div wire:poll.10s style="display:flex;flex-direction:column;gap:10px;max-height:560px;overflow-y:auto;padding:4px">
    @forelse ($messages as $m)
        @php
            $staff = $m->sender_type === 'admin';
            $bg = $m->is_internal ? '#f3f4f6' : ($staff ? '#c8102e' : '#ffffff');
            $fg = $staff && ! $m->is_internal ? '#ffffff' : '#111827';
        @endphp
        <div style="display:flex;justify-content:{{ $staff ? 'flex-end' : 'flex-start' }}">
            <div style="max-width:75%;background:{{ $bg }};color:{{ $fg }};border:1px solid {{ $staff && ! $m->is_internal ? '#c8102e' : '#e5e7eb' }};border-radius:16px;{{ $staff ? 'border-bottom-right-radius:4px' : 'border-bottom-left-radius:4px' }};padding:10px 14px;box-shadow:0 1px 2px rgba(0,0,0,.05)">
                <div style="font-size:11px;font-weight:600;opacity:.75;margin-bottom:4px">
                    {{ $m->is_internal ? '🔒 Internal note · ' : '' }}{{ $staff ? ($agents[$m->sender_id] ?? 'Support') : ($record->user?->name ?? 'User') }} · {{ $m->created_at?->timezone('Asia/Karachi')->format('d M, h:i A') }}
                </div>
                <div style="white-space:pre-wrap;font-size:14px;line-height:1.45">{{ $m->body }}</div>
                @if ($m->attachment_path)
                    <div style="font-size:12px;margin-top:6px;opacity:.8">📎 Attachment</div>
                @endif
            </div>
        </div>
    @empty
        <p style="color:#6b7280">No messages yet.</p>
    @endforelse
    @if ($record->status === 'closed')
        <p style="text-align:center;font-size:12px;color:#16a34a;margin-top:6px">✓ Closed {{ $record->closed_at?->timezone('Asia/Karachi')->format('d M, h:i A') }}</p>
    @endif
</div>
