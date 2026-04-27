@extends('layouts.app')
@section('title', 'Messages')

@push('styles')
<style>
    .msg-panel { display: flex; height: calc(100vh - 180px); min-height: 500px; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; background: #fff; }
    .msg-sidebar { width: 280px; flex-shrink: 0; border-right: 1px solid #f1f5f9; display: flex; flex-direction: column; }
    .msg-sidebar-header { padding: .9rem 1rem; border-bottom: 1px solid #f1f5f9; }
    .msg-sidebar-body { flex: 1; overflow-y: auto; }
    .msg-thread { flex: 1; display: flex; flex-direction: column; }
    .thread-header { padding: .9rem 1.25rem; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: .75rem; }
    .chat-body { flex: 1; overflow-y: auto; padding: 1.25rem; display: flex; flex-direction: column; gap: .75rem; }
    .chat-body::-webkit-scrollbar { width: 4px; }
    .chat-body::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 4px; }
    .bubble-wrap { display: flex; align-items: flex-end; gap: .5rem; }
    .bubble-wrap.mine { flex-direction: row-reverse; }
    .bubble-wrap > div:not(.avatar-sm) { min-width: 0; max-width: 70%; }
    .bubble {
        display: block;
        width: 100%;
        padding: .65rem 1rem;
        font-size: .86rem;
        line-height: 1.5;
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }
    .bubble.theirs { background: #f1f5f9; color: #1e293b; border-radius: 18px 18px 18px 4px; }
    .bubble.mine { background: #1a56db; color: #fff; border-radius: 18px 18px 4px 18px; }
    .bubble-meta { font-size: .68rem; color: #94a3b8; margin-top: .2rem; }
    .bubble-wrap.mine .bubble-meta { text-align: right; }
    .bubble-sender { font-size: .7rem; font-weight: 600; color: #64748b; margin-bottom: .2rem; }
    .bubble-wrap.mine .bubble-sender { text-align: right; }
    .avatar-sm { width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 700; flex-shrink: 0; }
    .chat-footer { padding: 1rem 1.25rem; border-top: 1px solid #f1f5f9; }
    .chat-input { border: 1px solid #e2e8f0; border-radius: 12px; padding: .65rem 1rem; font-size: .88rem; resize: none; width: 100%; transition: border-color .15s, box-shadow .15s; background: #f8fafc; }
    .chat-input:focus { outline: none; border-color: #1a56db; box-shadow: 0 0 0 3px rgba(26,86,219,.1); background: #fff; }
    .conv-item { display: flex; align-items: center; gap: .75rem; padding: .85rem 1rem; cursor: pointer; border-bottom: 1px solid #f8fafc; transition: background .15s; text-decoration: none; }
    .conv-item:hover, .conv-item.active { background: #f8fafc; }
    .conv-item.active { background: #eff6ff; border-right: 3px solid #1a56db; }
    .date-divider { display: flex; align-items: center; gap: .75rem; color: #94a3b8; font-size: .72rem; margin: .5rem 0; }
    .date-divider::before, .date-divider::after { content: ''; flex: 1; height: 1px; background: #f1f5f9; }
    @media (max-width: 767px) {
        .msg-sidebar { width: 100%; border-right: none; }
        .msg-thread { display: none; }
        .msg-panel.show-thread .msg-sidebar { display: none; }
        .msg-panel.show-thread .msg-thread { display: flex; }
        .bubble-wrap > div:not(.avatar-sm) { max-width: 80%; }
    }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="fw-bold mb-0">Messages</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Communicate with barangay staff</p>
    </div>
</div>

<div class="msg-panel" id="msgPanel">

    {{-- Sidebar: conversation list --}}
    <div class="msg-sidebar">
        <div class="msg-sidebar-header">
            <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8">Conversations</div>
        </div>
        <div class="msg-sidebar-body">
            {{-- Always show barangay staff thread --}}
            @if($admin)
            <a href="{{ route('resident.messages.index') }}" class="conv-item active">
                <div style="position:relative;flex-shrink:0">
                    <div style="width:40px;height:40px;border-radius:50%;background:#1a56db;display:flex;align-items:center;justify-content:center;font-size:.9rem;font-weight:800;color:#fff">
                        <i class="bi bi-building-fill" style="font-size:.85rem"></i>
                    </div>
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div style="font-size:.84rem;font-weight:600;color:#1e293b">Barangay Office</div>
                    @if($messages->isNotEmpty())
                    <div style="font-size:.75rem;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        {{ Str::limit($messages->last()->body, 35) }}
                    </div>
                    @else
                    <div style="font-size:.75rem;color:#94a3b8">Start a conversation</div>
                    @endif
                </div>
            </a>
            @endif
        </div>
    </div>

    {{-- Thread --}}
    <div class="msg-thread">
        {{-- Thread header --}}
        <div class="thread-header">
            <div style="width:36px;height:36px;border-radius:50%;background:#1a56db;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi bi-building-fill text-white" style="font-size:.8rem"></i>
            </div>
            <div>
                <div class="fw-bold" style="font-size:.9rem">Barangay Office</div>
                <div class="text-muted" style="font-size:.72rem">Official barangay staff</div>
            </div>
        </div>

        {{-- Messages --}}
        <div class="chat-body" id="chatBody">
            @if($messages->isEmpty())
            <div class="text-center text-muted my-auto">
                <i class="bi bi-chat-square d-block fs-2 mb-2 opacity-25"></i>
                <div style="font-size:.84rem">No messages yet. Send your first message below.</div>
            </div>
            @else
            @php $lastDate = null; @endphp
            @foreach($messages as $msg)
                @php
                    $mine    = $msg->sender_id === auth()->id();
                    $msgDate = $msg->created_at->toDateString();
                @endphp

                @if($msgDate !== $lastDate)
                <div class="date-divider">{{ $msg->created_at->isToday() ? 'Today' : ($msg->created_at->isYesterday() ? 'Yesterday' : $msg->created_at->format('M d, Y')) }}</div>
                @php $lastDate = $msgDate; @endphp
                @endif

                <div class="bubble-wrap {{ $mine ? 'mine' : '' }}">
                    @if(!$mine)
                    <div class="avatar-sm" style="background:#1a56db;color:#fff">
                        <i class="bi bi-building-fill" style="font-size:.7rem"></i>
                    </div>
                    @endif
                    <div>
                        <div class="bubble-sender">{{ $mine ? 'You' : $msg->sender->name }}</div>
                        <div class="bubble {{ $mine ? 'mine' : 'theirs' }}">{{ $msg->body }}</div>
                        <div class="bubble-meta">
                            {{ $msg->created_at->format('h:i A') }}
                            @if($mine && $msg->read_at)
                            <i class="bi bi-check2-all ms-1" style="color:#60a5fa"></i>
                            @elseif($mine)
                            <i class="bi bi-check2 ms-1"></i>
                            @endif
                        </div>
                    </div>
                    @if($mine)
                    <div class="avatar-sm" style="background:#eff6ff;color:#1a56db;font-weight:800">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    @endif
                </div>
            @endforeach
            @endif
        </div>

        {{-- Compose --}}
        <div class="chat-footer">
            @if(session('success'))
            <div class="alert alert-success py-2 mb-2" style="font-size:.8rem;border-radius:8px">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            </div>
            @endif
            <form method="POST" action="{{ route('resident.messages.store') }}" id="msgForm">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $admin?->id ?? 1 }}">
                <div class="d-flex gap-2 align-items-end">
                    <textarea name="body" class="chat-input" rows="1"
                        placeholder="Type your message..."
                        required oninput="autoResize(this)"
                        onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();document.getElementById('msgForm').submit()}">{{ old('body') }}</textarea>
                    <button type="submit" class="btn btn-primary btn-sm d-flex align-items-center gap-1" style="height:40px;padding:.5rem .9rem;flex-shrink:0">
                        <i class="bi bi-send-fill"></i>
                        <span class="d-none d-sm-inline">Send</span>
                    </button>
                </div>
                <div class="text-muted mt-1" style="font-size:.7rem">Enter to send · Shift+Enter for new line</div>
                @error('body')<div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div>@enderror
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chatBody = document.getElementById('chatBody');
if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;

function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}
</script>
@endpush
