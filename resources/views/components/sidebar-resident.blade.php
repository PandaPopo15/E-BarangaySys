<div class="nav-group-label">My Portal</div>
<a href="{{ route('resident.dashboard') }}" class="nav-link {{ request()->routeIs('resident.dashboard') ? 'active' : '' }}">
    <i class="bi bi-house-fill"></i> Dashboard
</a>

<div class="nav-group-label">Services</div>
<a href="{{ route('resident.requests.index') }}" class="nav-link {{ request()->routeIs('resident.requests.index') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text-fill"></i> My Requests
</a>
<a href="{{ route('resident.requests.create') }}" class="nav-link {{ request()->routeIs('resident.requests.create') ? 'active' : '' }}">
    <i class="bi bi-plus-circle-fill"></i> New Request
</a>
<a href="{{ route('resident.appointments.index') }}" class="nav-link {{ request()->routeIs('resident.appointments.*') ? 'active' : '' }}">
    <i class="bi bi-calendar-fill"></i> Appointments
</a>

<div class="nav-group-label">Communication</div>
<a href="{{ route('resident.messages.index') }}" class="nav-link {{ request()->routeIs('resident.messages.*') ? 'active' : '' }}">
    @php $unread = auth()->user()->receivedMessages()->whereNull('read_at')->count(); @endphp
    <i class="bi bi-chat-fill"></i>
    <span class="flex-grow-1">Messages</span>
    @if($unread > 0)
    <span class="nav-badge">{{ $unread }}</span>
    @endif
</a>
<a href="{{ route('resident.reports.create') }}" class="nav-link {{ request()->routeIs('resident.reports.*') ? 'active' : '' }}">
    <i class="bi bi-flag-fill"></i> Report / Complaint
</a>

<div class="nav-group-label">Account</div>
<a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
    <i class="bi bi-person-circle"></i> My Profile
</a>
