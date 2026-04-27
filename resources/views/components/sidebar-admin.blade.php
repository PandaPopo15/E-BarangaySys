<div class="nav-group-label">Overview</div>
<a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <i class="bi bi-speedometer2"></i> Dashboard
</a>

<div class="nav-group-label">Records</div>
<a href="{{ route('admin.residents.index') }}" class="nav-link {{ request()->routeIs('admin.residents.*') ? 'active' : '' }}">
    @php $pendingResidents = \App\Models\Resident::where('status','pending')->count(); @endphp
    <i class="bi bi-people-fill"></i>
    <span class="flex-grow-1">Residents</span>
    @if($pendingResidents > 0)
    <span class="nav-badge">{{ $pendingResidents }}</span>
    @endif
</a>
<a href="{{ route('admin.requests.index') }}" class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text-fill"></i>
    <span class="flex-grow-1">Document Requests</span>
    @php $pending = \App\Models\DocumentRequest::where('status','pending')->count(); @endphp
    @if($pending > 0)
    <span class="nav-badge">{{ $pending }}</span>
    @endif
</a>
<a href="{{ route('admin.document-types.index') }}" class="nav-link {{ request()->routeIs('admin.document-types.*') ? 'active' : '' }}">
    <i class="bi bi-currency-dollar"></i> Document Fees
</a>
<a href="{{ route('admin.blotters.index') }}" class="nav-link {{ request()->routeIs('admin.blotters.*') ? 'active' : '' }}">
    <i class="bi bi-shield-exclamation"></i> Blotter Reports
</a>

<div class="nav-group-label">Operations</div>
<a href="{{ route('admin.appointments.index') }}" class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
    <i class="bi bi-calendar-check-fill"></i> Appointments
</a>
<a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
    <i class="bi bi-megaphone-fill"></i> Announcements
</a>
<a href="{{ route('admin.messages.index') }}" class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
    @php $adminUnread = \App\Models\Message::where('receiver_id', auth()->id())->whereNull('read_at')->count(); @endphp
    <i class="bi bi-chat-fill"></i>
    <span class="flex-grow-1">Messages</span>
    @if($adminUnread > 0)
    <span class="nav-badge">{{ $adminUnread }}</span>
    @endif
</a>
<a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
    <i class="bi bi-bar-chart-fill"></i> Reports
</a>
<a href="{{ route('admin.landing.edit') }}" class="nav-link {{ request()->routeIs('admin.landing.*') ? 'active' : '' }}">
    <i class="bi bi-globe2"></i> Landing Page
</a>
<a href="{{ route('admin.officials.index') }}" class="nav-link {{ request()->routeIs('admin.officials.*') ? 'active' : '' }}">
    <i class="bi bi-person-badge-fill"></i> Barangay Officials
</a>
<a href="{{ route('admin.feedbacks.index') }}" class="nav-link {{ request()->routeIs('admin.feedbacks.*') ? 'active' : '' }}">
    @php $newFeedbacks = \App\Models\Feedback::where('status','new')->count(); @endphp
    <i class="bi bi-flag-fill"></i>
    <span class="flex-grow-1">Feedback & Reports</span>
    @if($newFeedbacks > 0)
    <span class="nav-badge">{{ $newFeedbacks }}</span>
    @endif
</a>

<div class="nav-group-label">System</div>
<a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
    @php
        $pendingUsers = \App\Models\User::where('is_active', false)
            ->whereHas('role', fn($q) => $q->where('name', 'resident'))
            ->count();
    @endphp
    <i class="bi bi-person-gear"></i>
    <span class="flex-grow-1">User Management</span>
    @if($pendingUsers > 0)
    <span class="nav-badge">{{ $pendingUsers }}</span>
    @endif
</a>

<div class="nav-group-label">Account</div>
<a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
    <i class="bi bi-person-circle"></i> My Profile
</a>
