@php $isSuperAdmin = auth()->user()->isSuperAdmin(); @endphp
<div class="chat-header">
    <div class="chat-avatar">{{ strtoupper(substr(optional($active->church)->name, 0, 1)) }}</div>
    <div>
        <div style="font-weight:700">{{ optional($active->church)->name }}</div>
        <div style="font-size:.72rem;color:var(--muted)">{{ $isSuperAdmin ? 'Super Admin → Church' : 'Church → Super Admin' }}</div>
    </div>
</div>
<div class="chat-messages">
    @forelse($active->messages as $msg)
        <div class="msg {{ $msg->sender === ($isSuperAdmin ? 'superadmin' : 'church') ? 'sent' : 'recv' }}">
            <div class="msg-bubble">{{ $msg->body }}</div>
            <div class="msg-time">{{ $msg->created_at->format('g:i A · M j') }}</div>
        </div>
    @empty
        <div style="color:var(--muted);font-size:.84rem;text-align:center;margin-top:20px">No messages yet. Start the conversation below.</div>
    @endforelse
</div>
<form class="chat-input-area" method="POST" action="{{ route('inbox.send', $active->church) }}">
    @csrf
    <input class="chat-input" name="body" type="text" placeholder="Type a message..." required autocomplete="off">
    <button type="submit" class="chat-send-btn">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
    </button>
</form>
