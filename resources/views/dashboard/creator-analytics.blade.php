<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Curseur personnalisé -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar')
        
        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-content">
                    <h2 class="page-title">Analytics</h2>
                    <div class="top-bar-actions">
                        <select class="analytics-period-select">
                            <option value="7">7 derniers jours</option>
                            <option value="30" selected>30 derniers jours</option>
                            <option value="90">3 derniers mois</option>
                            <option value="365">Cette année</option>
                        </select>
                        <button class="btn-notification" onclick="toggleNotifications()">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge" id="notificationBadge">{{ Auth::user()->notifications()->where('read', false)->count() ?: '' }}</span>
                        </button>
                        
                        <!-- Notifications Dropdown -->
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

                <!-- Key Metrics -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-primary">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $totalEvents }}</h3>
                            <p>Événements créés</p>
                            <span class="stat-change positive">
                                <i class="fas fa-arrow-up"></i> +{{ $eventsThisMonth }} ce mois
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-success">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ number_format($totalViews) }}</h3>
                            <p>Vues totales</p>
                            <span class="stat-change {{ $viewsThisWeek > 0 ? 'positive' : '' }}">
                                <i class="fas fa-arrow-{{ $viewsThisWeek >= 0 ? 'up' : 'down' }}"></i> {{ $viewsThisWeek >= 0 ? '+' : '' }}{{ $viewsThisWeek }}% cette semaine
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-warning">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ number_format($totalParticipants) }}</h3>
                            <p>Participants totaux</p>
                            <span class="stat-change {{ $participantsPercentageChange > 0 ? 'positive' : ($participantsPercentageChange < 0 ? 'negative' : '') }}">
                                <i class="fas fa-arrow-{{ $participantsPercentageChange >= 0 ? 'up' : 'down' }}"></i> {{ $participantsPercentageChange >= 0 ? '+' : '' }}{{ $participantsPercentageChange }}% ce mois
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-info">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ number_format($totalRevenue, 2) }} DH</h3>
                            <p>Revenus totaux</p>
                            <span class="stat-change {{ $revenuePercentageChange > 0 ? 'positive' : ($revenuePercentageChange < 0 ? 'negative' : '') }}">
                                <i class="fas fa-arrow-{{ $revenuePercentageChange >= 0 ? 'up' : 'down' }}"></i> {{ $revenuePercentageChange >= 0 ? '+' : '' }}{{ $revenuePercentageChange }}% ce mois
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 1 -->
                <div class="charts-grid">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Évolution des événements</h3>
                            <select class="chart-filter" id="eventsChartFilter">
                                <option value="7">7 jours</option>
                                <option value="30" selected>30 jours</option>
                                <option value="90">3 mois</option>
                                <option value="365">1 an</option>
                            </select>
                        </div>
                        <div class="chart-container">
                            <canvas id="eventsChart"></canvas>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Événements par statut</h3>
                        </div>
                        <div class="chart-container">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 2 -->
                <div class="charts-grid">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Revenus par mois</h3>
                            <select class="chart-filter" id="revenueChartFilter">
                                <option value="6" selected>6 mois</option>
                                <option value="12">12 mois</option>
                                <option value="24">2 ans</option>
                            </select>
                        </div>
                        <div class="chart-container">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Top événements</h3>
                            <span class="chart-subtitle">Par nombre de participants</span>
                        </div>
                        <div class="chart-container">
                            <canvas id="topEventsChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Performance Metrics -->
                <div class="section-card">
                    <div class="section-header">
                        <h3>Métriques de performance</h3>
                    </div>
                    <div class="metrics-grid">
                        <div class="metric-item">
                            <div class="metric-icon">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="metric-content">
                                <span class="metric-label">Taux de conversion</span>
                                <span class="metric-value">{{ $conversionRate }}%</span>
                            </div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="metric-content">
                                <span class="metric-label">Temps moyen de réservation</span>
                                <span class="metric-value">{{ $avgBookingTime ? $avgBookingTime . 'h' : '-' }}</span>
                            </div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="metric-content">
                                <span class="metric-label">Taux de remplissage moyen</span>
                                <span class="metric-value">{{ $avgFillRate }}%</span>
                            </div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="metric-content">
                                <span class="metric-label">Note moyenne</span>
                                <span class="metric-value">{{ $avgRating ? number_format($avgRating, 1) : '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Events Table -->
                <div class="section-card">
                    <div class="section-header">
                        <h3>Événements les plus performants</h3>
                        <a href="{{ route('events.index') }}" class="view-all-link">
                            Voir tout <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="top-events-list">
                        @forelse($topEvents as $event)
                            <div class="top-event-item">
                                <div class="top-event-info">
                                    @if($event->image)
                                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="top-event-image">
                                    @else
                                        <div class="top-event-image-placeholder">
                                            <i class="fas fa-calendar"></i>
                                        </div>
                                    @endif
                                    <div class="top-event-details">
                                        <h4>{{ $event->title }}</h4>
                                        <span class="top-event-date">{{ $event->start_date->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                                <div class="top-event-stats">
                                    <div class="top-event-stat">
                                        <span class="stat-label">Participants</span>
                                        <span class="stat-value">{{ $event->participant_count }}</span>
                                    </div>
                                    <div class="top-event-stat">
                                        <span class="stat-label">Revenus</span>
                                        <span class="stat-value">{{ number_format($event->revenue, 2) }} DH</span>
                                    </div>
                                    <div class="top-event-stat">
                                        <span class="stat-label">Taux</span>
                                        <span class="stat-value">{{ $event->capacity_percentage }}%</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state-inline">
                                <i class="fas fa-calendar-times"></i>
                                <p>Aucun événement publié</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <style>
        .analytics-period-select {
            padding: 10px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 0.9rem;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            cursor: pointer;
            transition: all 0.3s;
        }

        .analytics-period-select:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 24px;
        }

        .chart-subtitle {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 400;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        .metric-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            transition: all 0.3s;
        }

        .metric-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .metric-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .metric-content {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .metric-label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }

        .metric-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            font-family: 'Poppins', sans-serif;
        }

        .top-events-list {
            margin-top: 24px;
        }

        .top-event-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            margin-bottom: 12px;
            transition: all 0.3s;
        }

        .top-event-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary);
            transform: translateX(4px);
        }

        .top-event-info {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
        }

        .top-event-image {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            object-fit: cover;
            border: 0.5px solid var(--glass-border);
        }

        .top-event-image-placeholder {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: rgba(99, 102, 241, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0.5px solid var(--glass-border);
        }

        .top-event-image-placeholder i {
            font-size: 1.5rem;
            color: var(--primary);
        }

        .top-event-details h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .top-event-date {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .top-event-stats {
            display: flex;
            gap: 32px;
            align-items: center;
        }

        .top-event-stat {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .top-event-stat .stat-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .top-event-stat .stat-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
            font-family: 'Poppins', sans-serif;
        }

        .empty-state-inline {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            color: var(--text-secondary);
        }

        .empty-state-inline i {
            font-size: 2.5rem;
            margin-bottom: 12px;
            opacity: 0.5;
        }

        .empty-state-inline p {
            font-size: 0.95rem;
            color: var(--text-secondary);
        }

        @media (max-width: 1024px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .top-event-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .top-event-stats {
                width: 100%;
                justify-content: space-around;
            }

            .metrics-grid {
                grid-template-columns: 1fr;
            }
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
            document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary').forEach(el => {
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
        // Mobile menu toggle
        const sidebar = document.querySelector('.sidebar');
        const mobileToggle = document.querySelector('.mobile-menu-toggle');
        if (mobileToggle) {
            mobileToggle.addEventListener('click', () => { sidebar.classList.toggle('active'); });
        }

        // Chart.js configuration
        Chart.defaults.color = '#b0b0b0';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';

        // Events Evolution Chart
        const eventsCtx = document.getElementById('eventsChart');
        if (eventsCtx) {
            const eventsEvolutionData = @json($eventsEvolution);
            new Chart(eventsCtx, {
                type: 'line',
                data: {
                    labels: eventsEvolutionData.map(item => item.month),
                    datasets: [{
                        label: 'Événements créés',
                        data: eventsEvolutionData.map(item => item.count),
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

        // Status Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const eventsByStatus = @json($eventsByStatus);
            const publishedCount = eventsByStatus.published || 0;
            const draftCount = eventsByStatus.draft || 0;
            const cancelledCount = eventsByStatus.cancelled || 0;

            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Publiés', 'Brouillons', 'Annulés'],
                    datasets: [{
                        data: [publishedCount, draftCount, cancelledCount],
                        backgroundColor: [
                            '#6366f1',
                            '#818cf8',
                            '#ec4899'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#b0b0b0',
                                padding: 20,
                                font: {
                                    size: 12
                                }
                            }
                        }
                    }
                }
            });
        }

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            const revenueByMonthData = @json($revenueByMonth);
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: revenueByMonthData.map(item => item.month),
                    datasets: [{
                        label: 'Revenus (DH)',
                        data: revenueByMonthData.map(item => item.revenue),
                        backgroundColor: 'rgba(99, 102, 241, 0.6)',
                        borderColor: '#6366f1',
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

        // Top Events Chart
        const topEventsCtx = document.getElementById('topEventsChart');
        if (topEventsCtx) {
            const topEventsData = @json($topEventsForChart);
            // Pad with empty data if less than 3 events
            while (topEventsData.length < 3) {
                topEventsData.push({ title: '', participants: 0 });
            }
            new Chart(topEventsCtx, {
                type: 'bar',
                data: {
                    labels: topEventsData.map(item => item.title || 'N/A'),
                    datasets: [{
                        label: 'Participants',
                        data: topEventsData.map(item => item.participants),
                        backgroundColor: [
                            'rgba(99, 102, 241, 0.6)',
                            'rgba(236, 72, 153, 0.6)',
                            'rgba(129, 140, 248, 0.6)'
                        ],
                        borderColor: [
                            '#6366f1',
                            '#ec4899',
                            '#818cf8'
                        ],
                        borderWidth: 1,
                        borderRadius: 8
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            }
                        },
                        y: {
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
