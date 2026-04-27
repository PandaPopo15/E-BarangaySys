@extends('layouts.app')
@section('title', 'Messages')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">Messages</h5>
        <p class="text-muted mb-0" style="font-size:.8rem">Resident conversations and inquiries</p>
    </div>
    @if($unreadCount > 0)
    <span class="badge" style="background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:.8rem;padding:.4rem .75rem">
        <i class="bi bi-envelope-fill me-1"></i>{{ $unreadCount }} unread
    </span>
    @endif
</div>

@if($conversations->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-chat-square-text d-block fs-1 mb-3 opacity-25"></i>
        <div class="fw-semibold mb-1">No messages yet</div>
        <p style="font-size:.84rem">Resident messages will appear here.</p>
    </div>
</div>
@else
<div class="card">
    <div class="card-body p-0">
        @foreach($conversations as $partnerId => $latest)
        @php
            $partner = $latest->sender_id === auth()->id() ? $latest->receiver : $latest->sender;
            $isUnread = $latest->receiver_id === auth()->id() && is_null($latest->read_at);
        @endphp
        <a href="{{ route('admin.messages.show', $partner) }}"
            class="d-flex align-items-center gap-3 px-4 py-3 text-decoration-none border-bottom"
            style="border-color:#f1f5f9!important;transition:background .15s;{{ $isUnread ? 'background:#f8faff' : 'background:#fff' }}"
            onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='{{ $isUnread ? '#f8faff' : '#fff' }}'">

            {{-- Avatar --}}
            <div style="position:relative;flex-shrink:0">
                <div style="width:46px;height:46px;border-radius:50%;background:{{ $isUnread ? '#1a56db' : '#e2e8f0' }};display:flex;align-items:center;justify-content:center;font-size:.95rem;font-weight:800;color:{{ $isUnread ? '#fff' : '#64748b' }}">
                    {{ strtoupper(substr($partner->name ?? '?', 0, 1)) }}
                </div>
                @if($isUnread)
                <span style="position:absolute;top:0;right:0;width:12px;height:12px;border-radius:50%;background:#ef4444;border:2px solid #fff"></span>
                @endif
            </div>

            {{-- Content --}}
            <div class="flex-grow-1 overflow-hidden">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span style="font-size:.88rem;font-weight:{{ $isUnread ? '700' : '600' }};color:#1e293b">
                        {{ $partner->name ?? 'Unknown' }}
                    </span>
                    <span style="font-size:.72rem;color:#94a3b8;white-space:nowrap">
                        {{ $latest->created_at->diffForHumans() }}
                    </span>
                </div>
                <div style="font-size:.8rem;color:{{ $isUnread ? '#1e293b' : '#94a3b8' }};font-weight:{{ $isUnread ? '500' : '400' }};white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    @if($latest->sender_id === auth()->id())<span style="color:#94a3b8">You: </span>@endif
                    {{ Str::limit($latest->body, 60) }}
                </div>
            </div>

            <i class="bi bi-chevron-right" style="color:#cbd5e1;font-size:.75rem;flex-shrink:0"></i>
        </a>
        @endforeach
    </div>
</div>
@endif
@endsection
