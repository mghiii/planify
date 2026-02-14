<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billets - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    <h2 class="page-title">Billets</h2>
                    <div class="top-bar-actions">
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

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-primary">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $totalTicketsSold }}</h3>
                            <p>Billets vendus</p>
                            <span class="stat-change {{ $ticketsThisMonth > 0 ? 'positive' : '' }}">
                                <i class="fas fa-arrow-up"></i> +{{ $ticketsThisMonth }} ce mois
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
                            <span class="stat-change {{ $revenuePercentageChange > 0 ? 'positive' : ($revenuePercentageChange < 0 ? 'negative' : '') }}">
                                <i class="fas fa-arrow-{{ $revenuePercentageChange >= 0 ? 'up' : 'down' }}"></i> {{ $revenuePercentageChange >= 0 ? '+' : '' }}{{ $revenuePercentageChange }}% ce mois
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-warning">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $activeEvents }}</h3>
                            <p>Événements actifs</p>
                            <span class="stat-change">
                                <i class="fas fa-minus"></i> Stable
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-info">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $uniqueParticipants }}</h3>
                            <p>Participants uniques</p>
                            <span class="stat-change {{ $participantsThisWeek > 0 ? 'positive' : '' }}">
                                <i class="fas fa-arrow-up"></i> +{{ $participantsThisWeek }} cette semaine
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Filters and Search -->
                <div class="section-card filters-section">
                    <div class="filters-bar">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" id="searchTickets" value="{{ request('search') }}" placeholder="Rechercher un billet, participant, événement...">
                        </div>
                        <form method="GET" action="{{ route('creator.tickets') }}" class="filters-group">
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif
                            <select name="event_id" id="filterEvent" class="filter-select">
                                <option value="">Tous les événements</option>
                                @foreach($userEvents as $event)
                                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->title }}</option>
                                @endforeach
                            </select>
                            <select name="status" id="filterStatus" class="filter-select">
                                <option value="">Tous les statuts</option>
                                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                            </select>
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-filter"></i>
                                Filtrer
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Tickets List -->
                <div class="section-card">
                    <div class="section-header">
                        <h3>Liste des billets</h3>
                        <div class="section-actions">
                            <button class="btn-icon" title="Exporter">
                                <i class="fas fa-download"></i>
                            </button>
                            <button class="btn-icon" title="Actualiser">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>

                    <div class="tickets-table-wrapper">
                        <table class="tickets-table">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th>ID</th>
                                    <th>Événement</th>
                                    <th>Participant</th>
                                    <th>Date d'achat</th>
                                    <th>Prix</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ticketsTableBody">
                                @forelse($reservations as $reservation)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="ticket-checkbox" value="{{ $reservation->id }}">
                                        </td>
                                        <td>
                                            <span class="ticket-id">#{{ $reservation->id }}</span>
                                        </td>
                                        <td>
                                            <div class="ticket-event">
                                                @if($reservation->event->image)
                                                    <img src="{{ asset('storage/' . $reservation->event->image) }}" alt="{{ $reservation->event->title }}">
                                                @else
                                                    <div style="width: 40px; height: 40px; border-radius: 8px; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-calendar-alt" style="color: white; opacity: 0.7;"></i>
                                                    </div>
                                                @endif
                                                <div class="ticket-event-info">
                                                    <span class="ticket-event-name">{{ $reservation->event->title }}</span>
                                                    <span class="ticket-event-date">{{ $reservation->event->start_date->format('d/m/Y H:i') }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ticket-participant">
                                                <span class="ticket-participant-name">{{ $reservation->user->name }}</span>
                                                <span class="ticket-participant-email">{{ $reservation->user->email }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $reservation->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="ticket-price">{{ number_format($reservation->total_price, 2) }} DH</span>
                                        </td>
                                        <td>
                                            <span class="ticket-status {{ $reservation->status }}">
                                                @if($reservation->status === 'confirmed')
                                                    Confirmé
                                                @elseif($reservation->status === 'pending')
                                                    En attente
                                                @else
                                                    Annulé
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            <div class="ticket-actions">
                                                <a href="{{ route('reservations.show', $reservation->id) }}" class="btn-icon" title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="8">
                                            <div class="empty-state-inline">
                                                <i class="fas fa-ticket-alt"></i>
                                                <p>Aucun billet vendu pour le moment</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($reservations->hasPages())
                        <div class="pagination-wrapper" style="margin-top: 24px;">
                            {{ $reservations->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
    
    <style>
        /* Style spécifique pour la carte de revenu */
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
        
        .filters-bar {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filters-bar form {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
            width: 100%;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .search-box input {
            width: 100%;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .search-box input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            transition: all 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .search-box input::placeholder {
            color: var(--text-secondary);
        }

        .filters-group {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .filter-select {
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            cursor: pointer;
            transition: all 0.3s;
            min-width: 180px;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
        }

        .btn-filter {
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.08);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
        }

        .btn-filter:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--primary);
        }

        .section-actions {
            display: flex !important;
            flex-direction: row !important;
            gap: 8px;
            align-items: center;
        }

        .section-actions .btn-icon {
            width: 40px !important;
            height: 40px !important;
            flex: 0 0 auto !important;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 12px;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.3s;
            padding: 0;
        }

        .section-actions .btn-icon:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .filters-section {
            margin-bottom: 24px;
        }

        .tickets-table-wrapper {
            overflow-x: auto;
            margin-top: 0;
        }

        .tickets-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tickets-table thead {
            background: rgba(255, 255, 255, 0.03);
        }

        .tickets-table th {
            padding: 16px;
            text-align: left;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 0.5px solid var(--glass-border);
        }

        .tickets-table th:first-child {
            width: 40px;
        }

        .tickets-table td {
            padding: 20px 16px;
            border-bottom: 0.5px solid var(--glass-border);
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        .tickets-table tbody tr {
            transition: all 0.2s;
        }

        .tickets-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .tickets-table tbody tr.empty-row {
            background: transparent;
        }

        .tickets-table tbody tr.empty-row:hover {
            background: transparent;
        }

        .ticket-id {
            font-family: 'Courier New', monospace;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .ticket-event {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ticket-event img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
        }

        .ticket-event-info {
            display: flex;
            flex-direction: column;
        }

        .ticket-event-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .ticket-event-date {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .ticket-participant {
            display: flex;
            flex-direction: column;
        }

        .ticket-participant-name {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .ticket-participant-email {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .ticket-price {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.05rem;
        }

        .ticket-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .ticket-status.confirmed {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
            border: 0.5px solid rgba(34, 197, 94, 0.3);
        }

        .ticket-status.pending {
            background: rgba(251, 191, 36, 0.15);
            color: #fbbf24;
            border: 0.5px solid rgba(251, 191, 36, 0.3);
        }

        .ticket-status.cancelled {
            background: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            border: 0.5px solid rgba(239, 68, 68, 0.3);
        }

        .ticket-actions {
            display: flex;
            gap: 8px;
        }

        .empty-state-inline {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }

        .empty-state-inline i {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state-inline p {
            font-size: 1rem;
            color: var(--text-secondary);
        }

        @media (max-width: 768px) {
            .filters-bar {
                flex-direction: column;
            }

            .search-box {
                width: 100%;
            }

            .filters-group {
                width: 100%;
                flex-direction: column;
            }

            .filter-select {
                width: 100%;
            }

            .btn-filter {
                width: 100%;
                justify-content: center;
            }

            .tickets-table {
                font-size: 0.85rem;
            }

            .tickets-table th,
            .tickets-table td {
                padding: 12px 8px;
            }
        }
    </style>
    
    <script>
        // Curseur personnalisé - Desktop seulement
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            const cursor = document.querySelector('.custom-cursor');
            const cursorDot = document.querySelector('.custom-cursor-dot');
            let mouseX = 0, mouseY = 0, cursorX = 0, cursorY = 0, dotX = 0, dotY = 0;

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });

            function animateCursor() {
                cursorX += (mouseX - cursorX) * 0.1;
                cursorY += (mouseY - cursorY) * 0.1;
                cursor.style.left = cursorX + 'px';
                cursor.style.top = cursorY + 'px';
                dotX += (mouseX - dotX) * 0.2;
                dotY += (mouseY - dotY) * 0.2;
                cursorDot.style.left = dotX + 'px';
                cursorDot.style.top = dotY + 'px';
                requestAnimationFrame(animateCursor);
            }
            animateCursor();

            const hoverElements = document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary, .btn-create-event, .btn-filter');
            hoverElements.forEach(el => {
                el.addEventListener('mouseenter', () => {
                    cursor.classList.add('hover');
                    cursorDot.classList.add('hover');
                });
                el.addEventListener('mouseleave', () => {
                    cursor.classList.remove('hover');
                    cursorDot.classList.remove('hover');
                });
            });

            document.addEventListener('mousedown', () => {
                cursor.classList.add('click');
                cursorDot.classList.add('click');
            });
            document.addEventListener('mouseup', () => {
                cursor.classList.remove('click');
                cursorDot.classList.remove('click');
            });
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
                    document.querySelectorAll('.notification-item.unread').forEach(item => {
                        item.classList.remove('unread');
                    });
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
                    setTimeout(() => {
                        notification.remove();
                        updateNotificationBadge();
                    }, 300);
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

        // Mettre à jour le badge au chargement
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
            mobileToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }

        // Search functionality - auto-submit on Enter
        document.getElementById('searchTickets')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const form = document.createElement('form');
                form.method = 'GET';
                form.action = '{{ route("creator.tickets") }}';
                
                const searchInput = document.createElement('input');
                searchInput.type = 'hidden';
                searchInput.name = 'search';
                searchInput.value = this.value;
                form.appendChild(searchInput);
                
                // Preserve existing filters
                const eventId = document.getElementById('filterEvent')?.value;
                const status = document.getElementById('filterStatus')?.value;
                
                if (eventId) {
                    const eventInput = document.createElement('input');
                    eventInput.type = 'hidden';
                    eventInput.name = 'event_id';
                    eventInput.value = eventId;
                    form.appendChild(eventInput);
                }
                
                if (status) {
                    const statusInput = document.createElement('input');
                    statusInput.type = 'hidden';
                    statusInput.name = 'status';
                    statusInput.value = status;
                    form.appendChild(statusInput);
                }
                
                document.body.appendChild(form);
                form.submit();
            }
        });

        // Filter functionality - auto-submit on change (optional)
        // Uncomment if you want auto-submit on select change
        // document.getElementById('filterEvent')?.addEventListener('change', function() {
        //     this.closest('form').submit();
        // });
        // document.getElementById('filterStatus')?.addEventListener('change', function() {
        //     this.closest('form').submit();
        // });

        // Select all checkbox
        document.getElementById('selectAll')?.addEventListener('change', function(e) {
            const checkboxes = document.querySelectorAll('#ticketsTableBody input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
        });
    </script>
</body>
</html>
