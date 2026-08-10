@extends('layouts.app')
@section('title', 'Inbox')
@section('content')

<div class="card" style="height:calc(100vh - 140px)">
    <div class="chat-layout" style="height:100%">
        <div class="chat-list">
            <div style="padding:12px 16px;border-bottom:1px solid var(--border);">
                <input type="text" class="form-control" placeholder="Search messages..." style="font-size:.8rem" onkeyup="filterChatList(this.value)">
            </div>
            @forelse($threads as $t)
                <a href="{{ route('inbox.show', $t->church) }}" class="chat-item {{ $active && $active->church_id == $t->church_id ? 'active' : '' }}" data-name="{{ strtolower(optional($t->church)->name) }}">
                    <div class="chat-avatar">{{ strtoupper(substr(optional($t->church)->name, 0, 1)) }}</div>
                    <div class="chat-info">
                        <div class="flex-between">
                            <span class="chat-name">{{ optional($t->church)->name }}</span>
                            <span class="chat-time">{{ optional($t->messages->first())->created_at?->format('g:i A') }}</span>
                        </div>
                        <div class="chat-preview">{{ optional($t->messages->first())->body }}</div>
                    </div>
                </a>
            @empty
                <div style="padding:16px;color:var(--muted);font-size:.84rem">No conversations yet.</div>
            @endforelse
        </div>
        <div class="chat-window" id="chat-window">
            @if($active)
                @include('inbox.partials.thread', ['active' => $active])
            @else
                <div style="display:flex;align-items:center;justify-content:center;height:100%;color:var(--muted)">Select a conversation</div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function filterChatList(val) {
    val = val.toLowerCase();
    document.querySelectorAll('.chat-item').forEach(el => {
        el.style.display = el.dataset.name.includes(val) ? '' : 'none';
    });
}
</script>
@endpush
