<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Curseur personnalisé -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar-admin')

        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-content">
                    <h2 class="page-title">Dashboard Administrateur</h2>
                    <div class="top-bar-actions">
                        <button class="btn-notification" onclick="toggleNotifications()">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge" id="notificationBadge">{{ Auth::user()->notifications()->where('read', false)->count() ?: '' }}</span>
                        </button>
                        
                        <div id="notificationsDropdown" class="notifications-dropdown">
                            <div class="notifications-header">
                                <h3>Notifications</h3>
                                <button class="btn-mark-all-read" onclick="markAllAsRead()">
                                    <i class="fas fa-check-double"></i>
                                    Tout marquer comme lu
                                </button>
                            </div>
                            <div class="notifications-list" id="notificationsList">
                                @php
                                    $recentNotifications = Auth::user()->notifications()->orderBy('created_at', 'desc')->limit(5)->get();
                                @endphp
                                @if($recentNotifications->count() > 0)
                                    @foreach($recentNotifications as $notification)
                                        <div class="notification-item {{ $notification->read ? '' : 'unread' }}" data-id="{{ $notification->id }}">
                                            <div class="notification-icon">
                                                <i class="{{ $notification->icon }}"></i>
                                            </div>
                                            <div class="notification-content">
                                                <h4>{{ $notification->title }}</h4>
                                                <p>{{ $notification->message }}</p>
                                                <span class="notification-time">{{ $notification->time_ago }}</span>
                                            </div>
                                            <button class="notification-close" onclick="removeNotification(this, {{ $notification->id }})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                @else
                                    <div style="padding: 20px; text-align: center; color: var(--text-secondary);">
                                        <p>Aucune notification</p>
                                    </div>
                                @endif
                            </div>
                            <div class="notifications-footer">
                                <a href="{{ route('creator.notifications') }}" class="view-all-notifications">Voir toutes les notifications</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <div class="dashboard-content-wrapper">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ number_format($totalUsers) }}</h3>
                            <p>Utilisateurs totaux</p>
                            <span class="stat-change">
                                <i class="fas fa-user-tie"></i> {{ $totalCreators }} créateurs
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-success">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ number_format($totalEvents) }}</h3>
                            <p>Événements totaux</p>
                            <span class="stat-change positive">
                                <i class="fas fa-check-circle"></i> {{ $publishedEvents }} publiés
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-warning">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ number_format($totalReservations) }}</h3>
                            <p>Réservations totales</p>
                            <span class="stat-change positive">
                                <i class="fas fa-check"></i> {{ $confirmedReservations }} confirmées
                            </span>
                        </div>
                    </div>

                    <div class="stat-card stat-card-revenue">
                        <div class="stat-icon stat-icon-revenue">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ number_format($totalRevenue, 2) }} DH</h3>
                            <p>Revenus totaux</p>
                            <span class="stat-change positive">
                                <i class="fas fa-arrow-up"></i> {{ number_format($revenueThisMonth, 2) }} DH ce mois
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="section-card">
                    <div class="section-header">
                        <h3>Actions rapides</h3>
                    </div>
                    <div class="quick-actions-grid">
                        <a href="{{ route('admin.users') }}" class="quick-action-card">
                            <div class="quick-action-icon" style="background: rgba(99, 102, 241, 0.2); color: #6366f1;">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="quick-action-content">
                                <h4>Gérer les utilisateurs</h4>
                                <p>{{ $totalUsers }} utilisateurs</p>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        <a href="{{ route('admin.events') }}" class="quick-action-card">
                            <div class="quick-action-icon" style="background: rgba(34, 197, 94, 0.2); color: #22c55e;">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div class="quick-action-content">
                                <h4>Gérer les événements</h4>
                                <p>{{ $totalEvents }} événements</p>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        <a href="{{ route('admin.reservations') }}" class="quick-action-card">
                            <div class="quick-action-icon" style="background: rgba(251, 191, 36, 0.2); color: #fbbf24;">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                            <div class="quick-action-content">
                                <h4>Gérer les réservations</h4>
                                <p>{{ $totalReservations }} réservations</p>
                            </div>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="charts-row">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Évolution des événements</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="eventsChart"></canvas>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Revenus par mois</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="section-card">
                    <div class="section-header">
                        <h3>Activité récente</h3>
                    </div>
                    <div class="activity-tabs">
                        <button class="activity-tab active" onclick="showActivityTab('events')">Événements</button>
                        <button class="activity-tab" onclick="showActivityTab('users')">Utilisateurs</button>
                        <button class="activity-tab" onclick="showActivityTab('reservations')">Réservations</button>
                    </div>
                    
                    <div id="activity-events" class="activity-content active">
                        <div class="activity-list">
                            @forelse($recentEvents as $event)
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: rgba(99, 102, 241, 0.2); color: #6366f1;">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    <div class="activity-details">
                                        <h4>{{ $event->title }}</h4>
                                        <p>Créé par <strong>{{ $event->creator->name }}</strong> • {{ $event->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="activity-badge status-{{ $event->status }}">{{ ucfirst($event->status) }}</span>
                                </div>
                            @empty
                                <p style="text-align: center; color: var(--text-secondary); padding: 20px;">Aucun événement récent</p>
                            @endforelse
                        </div>
                    </div>
                    
                    <div id="activity-users" class="activity-content">
                        <div class="activity-list">
                            @forelse($recentUsers as $user)
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: rgba(34, 197, 94, 0.2); color: #22c55e;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="activity-details">
                                        <h4>{{ $user->name }}</h4>
                                        <p>{{ $user->email }} • Inscrit {{ $user->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="activity-badge role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                                </div>
                            @empty
                                <p style="text-align: center; color: var(--text-secondary); padding: 20px;">Aucun utilisateur récent</p>
                            @endforelse
                        </div>
                    </div>
                    
                    <div id="activity-reservations" class="activity-content">
                        <div class="activity-list">
                            @forelse($recentReservations as $reservation)
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: rgba(251, 191, 36, 0.2); color: #fbbf24;">
                                        <i class="fas fa-ticket-alt"></i>
                                    </div>
                                    <div class="activity-details">
                                        <h4>{{ $reservation->event->title }}</h4>
                                        <p>Par <strong>{{ $reservation->user->name }}</strong> • {{ $reservation->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="activity-badge status-{{ $reservation->status }}">{{ ucfirst($reservation->status) }}</span>
                                </div>
                            @empty
                                <p style="text-align: center; color: var(--text-secondary); padding: 20px;">Aucune réservation récente</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <style>
        .stat-card-revenue {
            background: rgba(56, 29, 109, 0.6) !important;
            border: 0.5px solid rgba(99, 102, 241, 0.3) !important;
        }
        
        .stat-icon-revenue {
            background: rgba(34, 197, 94, 0.25) !important;
            color: #22c55e !important;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3) !important;
        }
        
        .stat-card-revenue .stat-content h3 {
            color: #ffffff !important;
            font-size: 2.25rem !important;
            font-weight: 700 !important;
        }
        
        .stat-card-revenue .stat-content p {
            color: rgba(255, 255, 255, 0.9) !important;
            font-size: 0.95rem !important;
        }
        
        .stat-card-revenue .stat-change.positive {
            background: rgba(34, 197, 94, 0.25) !important;
            color: #22c55e !important;
            border: 0.5px solid rgba(34, 197, 94, 0.4) !important;
            padding: 6px 12px !important;
            border-radius: 12px !important;
            font-weight: 600 !important;
            font-size: 0.8rem !important;
            margin-top: 8px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }
        
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }
        
        .quick-action-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            text-decoration: none;
            color: var(--text-primary);
            transition: all 0.3s;
        }
        
        .quick-action-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        .quick-action-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .quick-action-content {
            flex: 1;
        }
        
        .quick-action-content h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .quick-action-content p {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }
        
        .quick-action-card i.fa-chevron-right {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        .activity-tabs {
            display: flex;
            gap: 8px;
            margin-top: 24px;
            border-bottom: 0.5px solid var(--glass-border);
        }
        
        .activity-tab {
            padding: 12px 20px;
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            color: var(--text-secondary);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
        }
        
        .activity-tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        
        .activity-tab:hover {
            color: var(--text-primary);
        }
        
        .activity-content {
            display: none;
            margin-top: 20px;
        }
        
        .activity-content.active {
            display: block;
        }
        
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 0.5px solid var(--glass-border);
            border-radius: 12px;
            transition: all 0.3s;
        }
        
        .activity-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary);
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }
        
        .activity-details {
            flex: 1;
        }
        
        .activity-details h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .activity-details p {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }
        
        .activity-badge {
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .activity-badge.status-published,
        .activity-badge.status-confirmed {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
        }
        
        .activity-badge.status-draft,
        .activity-badge.status-pending {
            background: rgba(251, 191, 36, 0.15);
            color: #fbbf24;
        }
        
        .activity-badge.status-cancelled {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
        }
        
        .activity-badge.role-admin {
            background: rgba(99, 102, 241, 0.15);
            color: #6366f1;
        }
        
        .activity-badge.role-creator {
            background: rgba(236, 72, 153, 0.15);
            color: #ec4899;
        }
        
        .activity-badge.role-user {
            background: rgba(129, 140, 248, 0.15);
            color: #818cf8;
        }
    </style>
    
    <script>
        // Curseur personnalisé
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            const cursor = document.querySelector('.custom-cursor');
            const cursorDot = document.querySelector('.custom-cursor-dot');
            let mouseX = 0, mouseY = 0, cursorX = 0, cursorY = 0, dotX = 0, dotY = 0;
            document.addEventListener('mousemove', (e) => { mouseX = e.clientX; mouseY = e.clientY; });
            function animateCursor() {
                cursorX += (mouseX - cursorX) * 0.1; cursorY += (mouseY - cursorY) * 0.1;
                cursor.style.left = cursorX + 'px'; cursor.style.top = cursorY + 'px';
                dotX += (mouseX - dotX) * 0.2; dotY += (mouseY - dotY) * 0.2;
                cursorDot.style.left = dotX + 'px'; cursorDot.style.top = dotY + 'px';
                requestAnimationFrame(animateCursor);
            }
            animateCursor();
            document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary, .quick-action-card').forEach(el => {
                el.addEventListener('mouseenter', () => { cursor.classList.add('hover'); cursorDot.classList.add('hover'); });
                el.addEventListener('mouseleave', () => { cursor.classList.remove('hover'); cursorDot.classList.remove('hover'); });
            });
            document.addEventListener('mousedown', () => { cursor.classList.add('click'); cursorDot.classList.add('click'); });
            document.addEventListener('mouseup', () => { cursor.classList.remove('click'); cursorDot.classList.remove('click'); });
        }
        
        // Notifications
        function toggleNotifications() {
            const dropdown = document.getElementById('notificationsDropdown');
            const button = document.querySelector('.btn-notification');
            dropdown.classList.toggle('active');
            button.classList.toggle('active');
        }
        
        function markAllAsRead() {
            fetch('/notifications/read-all', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.querySelectorAll('.notification-item.unread').forEach(item => item.classList.remove('unread'));
                    updateNotificationBadge();
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        function removeNotification(button, id) {
            fetch(`/notifications/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const notification = button.closest('.notification-item');
                    notification.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => { notification.remove(); updateNotificationBadge(); }, 300);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        function updateNotificationBadge() {
            fetch('/notifications/unread-count')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notificationBadge');
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error:', error));
        }
        
        updateNotificationBadge();
        
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('notificationsDropdown');
            const button = document.querySelector('.btn-notification');
            if (dropdown && !dropdown.contains(e.target) && !button.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
        
        // Activity tabs
        function showActivityTab(tab) {
            document.querySelectorAll('.activity-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.activity-content').forEach(c => c.classList.remove('active'));
            event.target.classList.add('active');
            document.getElementById(`activity-${tab}`).classList.add('active');
        }
        
        // Charts
        Chart.defaults.color = '#b0b0b0';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';
        
        // Events Chart
        const eventsCtx = document.getElementById('eventsChart');
        if (eventsCtx) {
            const eventsData = @json($eventsByMonth);
            new Chart(eventsCtx, {
                type: 'line',
                data: {
                    labels: eventsData.map(item => item.month),
                    datasets: [{
                        label: 'Événements créés',
                        data: eventsData.map(item => item.count),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            }
                        }
                    }
                }
            });
        }
        
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            const revenueData = @json($revenueByMonth);
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: revenueData.map(item => item.month),
                    datasets: [{
                        label: 'Revenus (DH)',
                        data: revenueData.map(item => item.revenue),
                        backgroundColor: 'rgba(34, 197, 94, 0.6)',
                        borderColor: '#22c55e',
                        borderWidth: 1,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            },
                            ticks: {
                                callback: function(value) {
                                    return value + ' DH';
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>
