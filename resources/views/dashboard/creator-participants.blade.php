<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants - Planify</title>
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
                    <h2 class="page-title">Participants</h2>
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
                        <div class="stat-icon stat-icon-success">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $publishedEventsCount }}</h3>
                            <p>Événements publiés</p>
                            <span class="stat-change">
                                <i class="fas fa-minus"></i> Stable
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-warning">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $uniqueParticipants }}</h3>
                            <p>Participants uniques</p>
                            <span class="stat-change {{ $uniqueParticipantsPercentageChange > 0 ? 'positive' : ($uniqueParticipantsPercentageChange < 0 ? 'negative' : '') }}">
                                <i class="fas fa-arrow-{{ $uniqueParticipantsPercentageChange >= 0 ? 'up' : 'down' }}"></i> {{ $uniqueParticipantsPercentageChange >= 0 ? '+' : '' }}{{ $uniqueParticipantsPercentageChange }}% cette semaine
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-info">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $participationRate }}%</h3>
                            <p>Taux de participation</p>
                            <span class="stat-change">
                                <i class="fas fa-minus"></i> Stable
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Search and Filter -->
                <div class="section-card filters-section">
                    <form method="GET" action="{{ route('creator.participants') }}" class="filters-bar">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" id="searchParticipants" placeholder="Rechercher un participant, événement..." value="{{ request('search') }}">
                        </div>
                        <div class="filters-group">
                            <select name="event_id" id="filterEvent" class="filter-select">
                                <option value="">Tous les événements</option>
                                @foreach($userEvents as $event)
                                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->title }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-filter"></i>
                                Filtrer
                            </button>
                            @if(request('search') || request('event_id'))
                                <a href="{{ route('creator.participants') }}" class="btn-filter" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.3); color: #ef4444;">
                                    <i class="fas fa-times"></i>
                                    Réinitialiser
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Events with Participants -->
                <div class="events-participants-container">
                    @forelse($events as $event)
                        <div class="event-participants-card" data-event-id="{{ $event->id }}">
                            <div class="event-participants-header">
                                <div class="event-info">
                                    @if($event->image)
                                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="event-thumbnail">
                                    @else
                                        <div class="event-thumbnail-placeholder">
                                            <i class="fas fa-calendar"></i>
                                        </div>
                                    @endif
                                    <div class="event-details">
                                        <h3>{{ $event->title }}</h3>
                                        <div class="event-meta">
                                            <span><i class="fas fa-calendar"></i> {{ $event->start_date->format('d/m/Y à H:i') }}</span>
                                            <span><i class="fas fa-map-marker-alt"></i> {{ $event->location }}</span>
                                            @if($event->price)
                                                <span><i class="fas fa-coins"></i> {{ number_format($event->price, 2) }} DH</span>
                                            @else
                                                <span><i class="fas fa-gift"></i> Gratuit</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="event-stats">
                                    <div class="participant-count">
                                        <span class="count-number">{{ $event->participant_count }}</span>
                                        <span class="count-label">Participants</span>
                                    </div>
                                    @if($event->max_participants)
                                        <div class="capacity-info">
                                            <span>Capacité: {{ $event->max_participants }}</span>
                                            <div class="capacity-bar">
                                                <div class="capacity-fill" style="width: {{ min($event->capacity_percentage, 100) }}%"></div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="participants-list">
                                <div class="participants-list-header">
                                    <h4>Liste des participants</h4>
                                    <button class="btn-toggle-participants" onclick="toggleParticipants({{ $event->id }})" data-event-id="{{ $event->id }}">
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </div>
                                <div class="participants-content" id="participants-{{ $event->id }}" style="display: none;">
                                    <div class="participants-loading" id="loading-{{ $event->id }}" style="text-align: center; padding: 20px; color: var(--text-secondary);">
                                        <i class="fas fa-spinner fa-spin"></i> Chargement...
                                    </div>
                                    <div class="participants-list-content" id="participants-list-{{ $event->id }}" style="display: none;"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="section-card">
                            <div class="empty-state-full">
                                <div class="empty-icon-wrapper">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <h3>Aucun événement publié</h3>
                                <p>Créez et publiez des événements pour commencer à recevoir des participants</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
    
    <style>
        .filters-section {
            margin-bottom: 24px;
        }

        .filters-bar {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
            display: flex;
            align-items: center;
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

        .events-participants-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .event-participants-card {
            background: var(--glass-light);
            backdrop-filter: blur(20px) saturate(180%);
            border: 0.5px solid var(--glass-border);
            border-radius: 24px;
            padding: 24px;
            box-shadow: var(--shadow-ios);
            transition: all 0.3s;
        }

        .event-participants-card:hover {
            box-shadow: var(--shadow-ios-lg);
            transform: translateY(-2px);
        }

        .event-participants-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 0.5px solid var(--glass-border);
        }

        .event-info {
            display: flex;
            gap: 16px;
            flex: 1;
        }

        .event-thumbnail {
            width: 80px;
            height: 80px;
            border-radius: 16px;
            object-fit: cover;
            border: 0.5px solid var(--glass-border);
        }

        .event-thumbnail-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 16px;
            background: rgba(99, 102, 241, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0.5px solid var(--glass-border);
        }

        .event-thumbnail-placeholder i {
            font-size: 2rem;
            color: var(--primary);
        }

        .event-details h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .event-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .event-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .event-meta i {
            font-size: 0.85rem;
            color: var(--primary);
        }

        .event-stats {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .participant-count {
            text-align: right;
        }

        .count-number {
            display: block;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1;
        }

        .count-label {
            display: block;
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        .capacity-info {
            text-align: right;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .capacity-bar {
            width: 120px;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            margin-top: 6px;
        }

        .capacity-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 10px;
            transition: width 0.3s;
        }

        .participants-list {
            margin-top: 20px;
        }

        .participants-list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .participants-list-header h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .btn-toggle-participants {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 12px;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-toggle-participants:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary);
        }

        .btn-toggle-participants i {
            transition: transform 0.3s;
        }

        .btn-toggle-participants.active i {
            transform: rotate(180deg);
        }

        .participants-content {
            margin-top: 16px;
        }

        .participant-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            margin-bottom: 12px;
            transition: all 0.3s;
        }

        .participant-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary);
        }

        .participant-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }

        .participant-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .participant-details {
            display: flex;
            flex-direction: column;
        }

        .participant-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .participant-email {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .participant-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }

        .participant-date {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .participant-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .participant-status.confirmed {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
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

        @media (max-width: 768px) {
            .event-participants-header {
                flex-direction: column;
                gap: 16px;
            }

            .event-stats {
                align-items: flex-start;
                width: 100%;
            }

            .event-info {
                width: 100%;
            }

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
            document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary, .btn-filter').forEach(el => {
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

        // Toggle participants list
        function toggleParticipants(eventId) {
            const content = document.getElementById(`participants-${eventId}`);
            const loadingDiv = document.getElementById(`loading-${eventId}`);
            const listDiv = document.getElementById(`participants-list-${eventId}`);
            const button = document.querySelector(`[data-event-id="${eventId}"].btn-toggle-participants`);
            
            if (content.style.display === 'none') {
                content.style.display = 'block';
                button.classList.add('active');
                
                // Load participants if not already loaded
                if (!listDiv.dataset.loaded) {
                    loadParticipants(eventId);
                }
            } else {
                content.style.display = 'none';
                button.classList.remove('active');
            }
        }
        
        // Load participants for an event via AJAX
        function loadParticipants(eventId) {
            const loadingDiv = document.getElementById(`loading-${eventId}`);
            const listDiv = document.getElementById(`participants-list-${eventId}`);
            
            loadingDiv.style.display = 'block';
            listDiv.style.display = 'none';
            
            fetch(`/creator/events/${eventId}/participants`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                loadingDiv.style.display = 'none';
                
                if (data.success && data.participants.length > 0) {
                    let html = '';
                    data.participants.forEach(participant => {
                        const initials = participant.user_name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
                        html += `
                            <div class="participant-item">
                                <div class="participant-info">
                                    <div class="participant-avatar">${initials}</div>
                                    <div class="participant-details">
                                        <div class="participant-name">${participant.user_name}</div>
                                        <div class="participant-email">${participant.user_email}</div>
                                    </div>
                                </div>
                                <div class="participant-meta">
                                    <div class="participant-date">
                                        <i class="fas fa-calendar"></i> ${participant.created_at}
                                    </div>
                                    <div style="margin-top: 8px;">
                                        <span class="participant-status ${participant.status}">${participant.status === 'confirmed' ? 'Confirmé' : (participant.status === 'pending' ? 'En attente' : 'Annulé')}</span>
                                    </div>
                                    <div style="margin-top: 8px; font-size: 0.9rem; color: var(--text-secondary);">
                                        <i class="fas fa-ticket-alt"></i> ${participant.quantity} billet(s) - ${participant.total_price} DH
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    listDiv.innerHTML = html;
                    listDiv.style.display = 'block';
                    listDiv.dataset.loaded = 'true';
                } else {
                    listDiv.innerHTML = `
                        <div class="empty-state-inline">
                            <i class="fas fa-user-slash"></i>
                            <p>Aucun participant pour cet événement</p>
                        </div>
                    `;
                    listDiv.style.display = 'block';
                    listDiv.dataset.loaded = 'true';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                loadingDiv.style.display = 'none';
                listDiv.innerHTML = `
                    <div class="empty-state-inline">
                        <i class="fas fa-exclamation-triangle"></i>
                        <p>Erreur lors du chargement des participants</p>
                    </div>
                `;
                listDiv.style.display = 'block';
                listDiv.dataset.loaded = 'true';
            });
        }
    </script>
</body>
</html>
