<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <h1 class="sidebar-logo">PLANIFY</h1>
    </div>
    
    <nav class="sidebar-nav">
        <a href="{{ route('creator.dashboard') }}" class="nav-item {{ request()->routeIs('creator.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('events.index') }}" class="nav-item {{ request()->routeIs('events.index') ? 'active' : '' }}">
            <i class="fas fa-calendar"></i>
            <span>Mes événements</span>
        </a>
        <a href="{{ route('creator.tickets') }}" class="nav-item {{ request()->routeIs('creator.tickets') ? 'active' : '' }}">
            <i class="fas fa-ticket-alt"></i>
            <span>Billets</span>
        </a>
        <a href="{{ route('creator.participants') }}" class="nav-item {{ request()->routeIs('creator.participants') ? 'active' : '' }}">
            <i class="fas fa-users"></i>
            <span>Participants</span>
        </a>
        <a href="{{ route('creator.analytics') }}" class="nav-item {{ request()->routeIs('creator.analytics') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i>
            <span>Analytics</span>
        </a>
        <a href="{{ route('creator.profile') }}" class="nav-item {{ request()->routeIs('creator.profile') ? 'active' : '' }}">
            <i class="fas fa-user"></i>
            <span>Profil</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-profile">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="user-info">
                <span class="user-name">{{ Auth::user()->name }}</span>
                <span class="user-role">Créateur</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="btn-logout-sidebar">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>
</aside>
