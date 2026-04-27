@extends('layouts.app')
@section('title', 'Chat — ' . $user->name)

@push('styles')
<style>
    .chat-wrap { display: flex; flex-direction: column; height: calc(100vh - 200px); min-height: 400px; }
    .chat-body { flex: 1; overflow-y: auto; padding: 1.25rem; display: flex; flex-direction: column; gap: .75rem; }
    .chat-body::-webkit-scrollbar { width: 4px; }
    .chat-body::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 4px; }
    .bubble-wrap { display: flex; align-items: flex-end; gap: .5rem; }
    .bubble-wrap.mine { flex-direction: row-reverse; }
    .bubble-wrap > div:not(.avatar-sm) { min-width: 0; max-width: 68%; }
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
    .bubble.theirs {
        background: #f1f5f9; color: #1e293b;
        border-radius: 18px 18px 18px 4px;
    }
    .bubble.mine {
        background: #1a56db; color: #fff;
        border-radius: 18px 18px 4px 18px;
    }
    .bubble-meta { font-size: .68rem; color: #94a3b8; margin-top: .2rem; }
    .bubble-wrap.mine .bubble-meta { text-align: right; }
    .bubble-sender { font-size: .7rem; font-weight: 600; color: #64748b; margin-bottom: .2rem; }
    .bubble-wrap.mine .bubble-sender { text-align: right; }
    .avatar-sm {
        width: 30px; height: 30px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .75rem; font-weight: 700; flex-shrink: 0;
    }
    .chat-footer { padding: 1rem 1.25rem; border-top: 1px solid #f1f5f9; background: #fff; }
    .chat-input {
        border: 1px solid #e2e8f0; border-radius: 12px;
        padding: .65rem 1rem; font-size: .88rem; resize: none;
        width: 100%; transition: border-color .15s, box-shadow .15s;
        background: #f8fafc;
    }
    .chat-input:focus { outline: none; border-color: #1a56db; box-shadow: 0 0 0 3px rgba(26,86,219,.1); background: #fff; }
    .date-divider {
        display: flex; align-items: center; gap: .75rem;
        color: #94a3b8; font-size: .72rem; margin: .5rem 0;
    }
    .date-divider::before, .date-divider::after { content: ''; flex: 1; height: 1px; background: #f1f5f9; }
    @media (max-width: 767px) {
        .bubble-wrap > div:not(.avatar-sm) { max-width: 80%; }
    }
</style>
@endpush

@section('content')
{{-- Header --}}
<div class="d-flex align-items-center gap-3 mb-3">
    <a href="{{ route('admin.messages.index') }}" class="btn btn-sm" style="background:#f8fafc;border:1px solid #e2e8f0;color:#64748b">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div style="width:40px;height:40px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:.9rem;font-weight:800;color:#1a56db;flex-shrink:0">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
    <div>
        <div class="fw-bold" style="font-size:.95rem">{{ $user->name }}</div>
        <div class="text-muted" style="font-size:.75rem">{{ $user->email }} · {{ $user->role?->display_name ?? 'Resident' }}</div>
    </div>
</div>

<div class="card chat-wrap">
    {{-- Messages --}}
    <div class="chat-body" id="chatBody">
        @if($messages->isEmpty())
        <div class="text-center text-muted my-auto">
            <i class="bi bi-chat-square d-block fs-2 mb-2 opacity-25"></i>
            <div style="font-size:.84rem">No messages yet. Start the conversation below.</div>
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
                <div class="avatar-sm" style="background:#eff6ff;color:#1a56db">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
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
                <div class="avatar-sm" style="background:#1a56db;color:#fff">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                @endif
            </div>
        @endforeach
        @endif
    </div>

    {{-- Reply form --}}
    <div class="chat-footer">
        <form method="POST" action="{{ route('admin.messages.store') }}" id="replyForm">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $user->id }}">
            <div class="d-flex gap-2 align-items-end">
                <textarea name="body" id="msgBody" class="chat-input" rows="1"
                    placeholder="Type a message to {{ $user->name }}..."
                    required oninput="autoResize(this)"
                    onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();document.getElementById('replyForm').submit()}"></textarea>
                <button type="submit" class="btn btn-primary btn-sm d-flex align-items-center gap-1" style="height:40px;padding:.5rem .9rem;flex-shrink:0">
                    <i class="bi bi-send-fill"></i>
                    <span class="d-none d-sm-inline">Send</span>
                </button>
            </div>
            <div class="text-muted mt-1" style="font-size:.7rem">Press Enter to send · Shift+Enter for new line</div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-scroll to bottom
const chatBody = document.getElementById('chatBody');
if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;

// Auto-resize textarea
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}
</script>
@endpush
