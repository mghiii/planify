<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Créateur - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .btn-create-event {
            padding: 12px 24px !important;
            background: linear-gradient(135deg, #6366f1, #ec4899) !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 22px !important;
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            transition: all 0.3s !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4) !important;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif !important;
        }
        .btn-create-event:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 24px rgba(99, 102, 241, 0.5) !important;
        }
        .btn-create-event i {
            color: #ffffff !important;
        }
        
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
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Curseur personnalisé -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar')

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <header class="top-bar">
                <div class="top-bar-content">
                    <h2 class="page-title">Dashboard</h2>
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
                        <button class="btn-create-event" onclick="openEventModal()">
                            <i class="fas fa-plus"></i>
                            Créer un événement
                        </button>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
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
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ Auth::user()->events()->count() }}</h3>
                            <p>Événements créés</p>
                            <span class="stat-change {{ $eventsThisMonth > 0 ? 'positive' : '' }}">
                                <i class="fas fa-arrow-up"></i> +{{ $eventsThisMonth }} ce mois
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-success">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $totalParticipants }}</h3>
                            <p>Participants totaux</p>
                            <span class="stat-change {{ $participantsThisWeek > 0 ? 'positive' : '' }}">
                                <i class="fas fa-arrow-up"></i> +{{ $participantsThisWeek }} cette semaine
                            </span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-warning">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $totalTicketsSold }}</h3>
                            <p>Billets vendus</p>
                            <span class="stat-change {{ $ticketsSoldToday > 0 ? 'positive' : '' }}">
                                <i class="fas fa-arrow-up"></i> +{{ $ticketsSoldToday }} aujourd'hui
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
                </div>

                <!-- Charts Row -->
                <div class="charts-row">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3>Ventes par mois</h3>
                            <select class="chart-filter">
                                <option>6 derniers mois</option>
                                <option>12 derniers mois</option>
                                <option>Cette année</option>
                            </select>
                        </div>
                        <div class="chart-container">
                            <canvas id="salesChart"></canvas>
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

                <!-- Recent Events -->
                <div class="section-card">
                    <div class="section-header">
                        <h3>Mes événements récents</h3>
                        <a href="{{ route('events.index') }}" class="view-all-link">
                            Voir tout <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="events-grid">
                        @forelse($recentEvents as $event)
                            <div class="event-card" data-event-id="{{ $event->id }}" data-event-title="{{ $event->title }}" data-event-description="{{ $event->description }}" data-event-start="{{ $event->start_date->format('d/m/Y à H:i') }}" data-event-end="{{ $event->end_date->format('d/m/Y à H:i') }}" data-event-start-datetime="{{ $event->start_date->format('Y-m-d\TH:i') }}" data-event-end-datetime="{{ $event->end_date->format('Y-m-d\TH:i') }}" data-event-location="{{ $event->location }}" data-event-price="{{ $event->price }}" data-event-max="{{ $event->max_participants }}" data-event-status="{{ $event->status }}" data-event-image="{{ $event->image ? asset('storage/' . $event->image) : '' }}" data-event-image-path="{{ $event->image }}" data-event-creator="{{ $event->creator->name }}">
                                @if($event->image)
                                    <div class="event-image">
                                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}">
                                    </div>
                                @endif
                                <div class="event-card-content">
                                    <div class="event-header">
                                        <h4>{{ $event->title }}</h4>
                                        <span class="event-status status-{{ $event->status }}">{{ $event->status }}</span>
                                    </div>
                                    <p class="event-description">{{ \Illuminate\Support\Str::limit($event->description, 80) }}</p>
                                    <div class="event-details">
                                        <span><i class="fas fa-calendar"></i> {{ $event->start_date->format('d/m/Y') }}</span>
                                        <span><i class="fas fa-map-marker-alt"></i> {{ $event->location }}</span>
                                        @if($event->price)
                                            <span><i class="fas fa-coins"></i> {{ number_format($event->price, 2) }} DH</span>
                                        @else
                                            <span><i class="fas fa-gift"></i> Gratuit</span>
                                        @endif
                                    </div>
                                    <div class="event-actions">
                                        <button onclick="openEventEditModal({{ $event->id }})" class="btn-icon" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="openEventDetailModal({{ $event->id }})" class="btn-icon" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state-full">
                                <div class="empty-icon-wrapper">
                                    <i class="fas fa-calendar-plus"></i>
                                </div>
                                <h3>Vous n'avez pas encore créé d'événement</h3>
                                <p>Commencez à créer et gérer vos événements dès maintenant</p>
                                <button onclick="openEventModal()" class="btn-primary btn-empty-state">
                                    <i class="fas fa-plus"></i>
                                    <span>Créer mon premier événement</span>
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Chart des ventes
        const salesCtx = document.getElementById('salesChart');
        if (salesCtx) {
            const salesData = @json($salesByMonth);
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: salesData.map(item => item.month),
                    datasets: [{
                        label: 'Billets vendus',
                        data: salesData.map(item => item.sales),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointRadius: 5,
                        pointBackgroundColor: '#6366f1',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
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
                                color: '#b0b0b0'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            },
                            ticks: {
                                color: '#b0b0b0'
                            }
                        }
                    }
                }
            });
        }

        // Chart des statuts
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

        // Curseur personnalisé - Desktop seulement
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            const cursor = document.querySelector('.custom-cursor');
            const cursorDot = document.querySelector('.custom-cursor-dot');
            let mouseX = 0;
            let mouseY = 0;
            let cursorX = 0;
            let cursorY = 0;
            let dotX = 0;
            let dotY = 0;

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });

            function animateCursor() {
                // Animation fluide pour le cercle extérieur
                cursorX += (mouseX - cursorX) * 0.1;
                cursorY += (mouseY - cursorY) * 0.1;
                cursor.style.left = cursorX + 'px';
                cursor.style.top = cursorY + 'px';

                // Animation plus rapide pour le point central
                dotX += (mouseX - dotX) * 0.2;
                dotY += (mouseY - dotY) * 0.2;
                cursorDot.style.left = dotX + 'px';
                cursorDot.style.top = dotY + 'px';

                requestAnimationFrame(animateCursor);
            }
            animateCursor();

            // Effets au survol
            const hoverElements = document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary');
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

            // Effet au clic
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

        // Fermer les notifications en cliquant en dehors
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('notificationsDropdown');
            const button = document.querySelector('.btn-notification');
            if (dropdown && !dropdown.contains(e.target) && !button.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });

        // Mobile sidebar toggle
        const sidebar = document.querySelector('.sidebar');
        const mobileToggle = document.querySelector('.mobile-sidebar-toggle');
        
        if (mobileToggle) {
            mobileToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }

        // Event Modal
        function openEventModal() {
            document.getElementById('eventModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeEventModal() {
            document.getElementById('eventModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close modal on background click
        document.getElementById('eventModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEventModal();
            }
        });

        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEventModal();
                closeEventDetailModal();
                closeEventEditModal();
            }
        });

        // Event Edit Modal
        function openEventEditModal(eventId) {
            const eventCard = document.querySelector(`[data-event-id="${eventId}"]`);
            if (eventCard) {
                const eventData = {
                    id: eventCard.dataset.eventId,
                    title: eventCard.dataset.eventTitle,
                    description: eventCard.dataset.eventDescription,
                    start: eventCard.dataset.eventStartDatetime,
                    end: eventCard.dataset.eventEndDatetime,
                    location: eventCard.dataset.eventLocation,
                    price: eventCard.dataset.eventPrice,
                    max: eventCard.dataset.eventMax,
                    status: eventCard.dataset.eventStatus,
                    image: eventCard.dataset.eventImage,
                    imagePath: eventCard.dataset.eventImagePath
                };

                // Pré-remplir le formulaire
                document.getElementById('edit_modal_title').value = eventData.title;
                document.getElementById('edit_modal_description').value = eventData.description;
                document.getElementById('edit_modal_start_date').value = eventData.start;
                document.getElementById('edit_modal_end_date').value = eventData.end;
                document.getElementById('edit_modal_location').value = eventData.location;
                document.getElementById('edit_modal_price').value = eventData.price || '';
                document.getElementById('edit_modal_max_participants').value = eventData.max || '';

                // Sélectionner le statut
                document.querySelectorAll('#editEventModal input[name="status"]').forEach(radio => {
                    if (radio.value === eventData.status) {
                        radio.checked = true;
                    }
                });
                // Mettre à jour l'affichage des cartes de statut
                setTimeout(() => updateStatusCards(), 10);

                // Afficher l'image actuelle si elle existe
                const preview = document.getElementById('edit-modal-image-preview');
                if (eventData.image) {
                    preview.innerHTML = `<img src="${eventData.image}" alt="Current image"><span class="current-image-label">Image actuelle</span>`;
                } else {
                    preview.innerHTML = '';
                }

                // Mettre à jour l'action du formulaire
                document.getElementById('editEventForm').action = `/events/${eventData.id}`;

                // Ouvrir la popup
                document.getElementById('editEventModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeEventEditModal() {
            document.getElementById('editEventModal').classList.remove('active');
            document.body.style.overflow = '';
            // Réinitialiser le formulaire
            document.getElementById('editEventForm').reset();
            document.getElementById('edit-modal-image-preview').innerHTML = '';
        }

        function updateStatusCards() {
            document.querySelectorAll('#editEventModal .modal-status-card').forEach(card => {
                card.classList.remove('selected');
            });
            const selectedRadio = document.querySelector('#editEventModal input[name="status"]:checked');
            if (selectedRadio) {
                selectedRadio.closest('.modal-status-option').querySelector('.modal-status-card').classList.add('selected');
            }
        }

        // Close edit modal on background click
        document.getElementById('editEventModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEventEditModal();
            }
        });

        // Event Detail Modal
        function openEventDetailModal(eventId) {
            const eventCard = document.querySelector(`[data-event-id="${eventId}"]`);
            if (eventCard) {
                // Récupérer les données depuis les data attributes
                const eventData = {
                    id: eventCard.dataset.eventId,
                    title: eventCard.dataset.eventTitle,
                    description: eventCard.dataset.eventDescription,
                    start: eventCard.dataset.eventStart,
                    end: eventCard.dataset.eventEnd,
                    location: eventCard.dataset.eventLocation,
                    price: eventCard.dataset.eventPrice,
                    max: eventCard.dataset.eventMax,
                    status: eventCard.dataset.eventStatus,
                    image: eventCard.dataset.eventImage,
                    creator: eventCard.dataset.eventCreator
                };

                // Remplir la popup avec les données
                document.getElementById('detail-title').textContent = eventData.title;
                document.getElementById('detail-description').textContent = eventData.description;
                document.getElementById('detail-start').textContent = eventData.start;
                document.getElementById('detail-end').textContent = eventData.end;
                document.getElementById('detail-location').textContent = eventData.location;
                document.getElementById('detail-creator').textContent = eventData.creator;
                document.getElementById('detail-status').textContent = eventData.status;
                document.getElementById('detail-status').className = `event-status status-${eventData.status}`;

                if (eventData.price && parseFloat(eventData.price) > 0) {
                    document.getElementById('detail-price').innerHTML = `<span class="price-amount">${parseFloat(eventData.price).toFixed(2)} DH</span>`;
                    document.getElementById('detail-price').style.display = 'block';
                } else {
                    document.getElementById('detail-price').innerHTML = `<span class="price-free">Gratuit</span>`;
                    document.getElementById('detail-price').style.display = 'block';
                }

                if (eventData.max) {
                    document.getElementById('detail-max').textContent = `${eventData.max} personnes`;
                    document.getElementById('detail-max-row').style.display = 'flex';
                } else {
                    document.getElementById('detail-max-row').style.display = 'none';
                }

                if (eventData.image) {
                    document.getElementById('detail-image').src = eventData.image;
                    document.getElementById('detail-image-container').style.display = 'block';
                } else {
                    document.getElementById('detail-image-container').style.display = 'none';
                }

                // Ouvrir la popup
                document.getElementById('eventDetailModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeEventDetailModal() {
            document.getElementById('eventDetailModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close detail modal on background click
        document.getElementById('eventDetailModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEventDetailModal();
            }
        });
    </script>
</body>
</html>

<!-- Event Edit Modal -->
<div id="editEventModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2>Modifier l'événement</h2>
            <button class="modal-close" onclick="closeEventEditModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="editEventForm" method="POST" enctype="multipart/form-data" class="modal-form">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="modal-alert modal-alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="modal-form-group">
                <label for="edit_modal_title">
                    <i class="fas fa-heading"></i>
                    Titre de l'événement *
                </label>
                <input 
                    type="text" 
                    id="edit_modal_title" 
                    name="title" 
                    class="modal-input @error('title') error @enderror" 
                    required
                >
            </div>

            <div class="modal-form-group">
                <label for="edit_modal_description">
                    <i class="fas fa-align-left"></i>
                    Description *
                </label>
                <textarea 
                    id="edit_modal_description" 
                    name="description" 
                    class="modal-textarea @error('description') error @enderror" 
                    rows="4"
                    required
                ></textarea>
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label for="edit_modal_start_date">
                        <i class="fas fa-calendar-alt"></i>
                        Date de début *
                    </label>
                    <input 
                        type="datetime-local" 
                        id="edit_modal_start_date" 
                        name="start_date" 
                        class="modal-input @error('start_date') error @enderror" 
                        required
                    >
                </div>

                <div class="modal-form-group">
                    <label for="edit_modal_end_date">
                        <i class="fas fa-calendar-check"></i>
                        Date de fin *
                    </label>
                    <input 
                        type="datetime-local" 
                        id="edit_modal_end_date" 
                        name="end_date" 
                        class="modal-input @error('end_date') error @enderror" 
                        required
                    >
                </div>
            </div>

            <div class="modal-form-group">
                <label for="edit_modal_location">
                    <i class="fas fa-map-marker-alt"></i>
                    Lieu *
                </label>
                <input 
                    type="text" 
                    id="edit_modal_location" 
                    name="location" 
                    class="modal-input @error('location') error @enderror" 
                    required
                >
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label for="edit_modal_price">
                        <i class="fas fa-coins"></i>
                        Prix (DH)
                    </label>
                    <input 
                        type="number" 
                        id="edit_modal_price" 
                        name="price" 
                        class="modal-input @error('price') error @enderror" 
                        step="0.01"
                        min="0"
                    >
                </div>

                <div class="modal-form-group">
                    <label for="edit_modal_max_participants">
                        <i class="fas fa-users"></i>
                        Participants max
                    </label>
                    <input 
                        type="number" 
                        id="edit_modal_max_participants" 
                        name="max_participants" 
                        class="modal-input @error('max_participants') error @enderror" 
                        min="1"
                    >
                </div>
            </div>

            <div class="modal-form-group">
                <label for="edit_modal_image">
                    <i class="fas fa-image"></i>
                    Image de l'événement
                </label>
                <input 
                    type="file" 
                    id="edit_modal_image" 
                    name="image" 
                    accept="image/*"
                    class="modal-file-input @error('image') error @enderror"
                    onchange="previewEditModalImage(this)"
                >
                <label for="edit_modal_image" class="modal-file-label">
                    <i class="fas fa-upload"></i>
                    <span>Changer l'image</span>
                </label>
                <div id="edit-modal-image-preview" class="modal-image-preview"></div>
            </div>

            <div class="modal-form-group">
                <label for="edit_modal_status">
                    <i class="fas fa-toggle-on"></i>
                    Statut *
                </label>
                <div class="modal-status-selector">
                    <label class="modal-status-option">
                        <input type="radio" name="status" value="draft" required>
                        <div class="modal-status-card">
                            <i class="fas fa-edit"></i>
                            <span>Brouillon</span>
                        </div>
                    </label>
                    <label class="modal-status-option">
                        <input type="radio" name="status" value="published">
                        <div class="modal-status-card">
                            <i class="fas fa-globe"></i>
                            <span>Publié</span>
                        </div>
                    </label>
                    <label class="modal-status-option">
                        <input type="radio" name="status" value="cancelled">
                        <div class="modal-status-card">
                            <i class="fas fa-times-circle"></i>
                            <span>Annulé</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="modal-btn-secondary" onclick="closeEventEditModal()">
                    Annuler
                </button>
                <button type="submit" class="modal-btn-primary">
                    <i class="fas fa-save"></i>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewEditModalImage(input) {
        const preview = document.getElementById('edit-modal-image-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            // Garder l'image actuelle si elle existe
            const currentImg = preview.querySelector('img[src*="storage"]');
            if (currentImg) {
                preview.innerHTML = currentImg.outerHTML + '<span class="current-image-label">Image actuelle</span>';
            }
        }
    }

    // Gérer les changements de statut dans la popup d'édition
    document.querySelectorAll('#editEventModal input[name="status"]').forEach(radio => {
        radio.addEventListener('change', function() {
            updateStatusCards();
        });
    });
</script>

<!-- Event Detail Modal -->
<div id="eventDetailModal" class="modal-overlay">
    <div class="modal-container modal-detail">
        <div class="modal-header">
            <h2>Détails de l'événement</h2>
            <button class="modal-close" onclick="closeEventDetailModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-detail-content">
            <div id="detail-image-container" class="modal-detail-image" style="display: none;">
                <img id="detail-image" src="" alt="Event image">
            </div>

            <div class="modal-detail-body">
                <div class="modal-detail-header">
                    <div>
                        <h3 id="detail-title"></h3>
                        <span id="detail-status" class="event-status"></span>
                    </div>
                    <div id="detail-price" class="modal-detail-price"></div>
                </div>

                <div class="modal-detail-info">
                    <div class="modal-info-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <strong>Date de début</strong>
                            <p id="detail-start"></p>
                        </div>
                    </div>
                    <div class="modal-info-item">
                        <i class="fas fa-calendar-check"></i>
                        <div>
                            <strong>Date de fin</strong>
                            <p id="detail-end"></p>
                        </div>
                    </div>
                    <div class="modal-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Lieu</strong>
                            <p id="detail-location"></p>
                        </div>
                    </div>
                    <div id="detail-max-row" class="modal-info-item" style="display: none;">
                        <i class="fas fa-users"></i>
                        <div>
                            <strong>Participants maximum</strong>
                            <p id="detail-max"></p>
                        </div>
                    </div>
                    <div class="modal-info-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <strong>Créateur</strong>
                            <p id="detail-creator"></p>
                        </div>
                    </div>
                </div>

                <div class="modal-detail-description">
                    <h4>Description</h4>
                    <p id="detail-description"></p>
                </div>

                <div class="modal-detail-actions">
                    <button onclick="closeEventDetailModal()" class="modal-btn-secondary">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Creation Modal -->
<div id="eventModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h2>Créer un nouvel événement</h2>
            <button class="modal-close" onclick="closeEventModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="modal-form">
            @csrf

            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="modal-form-group">
                <label for="modal_title">
                    <i class="fas fa-heading"></i>
                    Titre de l'événement *
                </label>
                <input 
                    type="text" 
                    id="modal_title" 
                    name="title" 
                    value="{{ old('title') }}"
                    class="modal-input @error('title') error @enderror" 
                    placeholder="Ex: Conférence Tech 2024"
                    required
                    autofocus
                >
            </div>

            <div class="modal-form-group">
                <label for="modal_description">
                    <i class="fas fa-align-left"></i>
                    Description *
                </label>
                <textarea 
                    id="modal_description" 
                    name="description" 
                    class="modal-textarea @error('description') error @enderror" 
                    rows="4"
                    placeholder="Décrivez votre événement..."
                    required
                >{{ old('description') }}</textarea>
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                    <label for="modal_start_date">
                        <i class="fas fa-calendar-alt"></i>
                        Date de début *
                    </label>
                    <input 
                        type="datetime-local" 
                        id="modal_start_date" 
                        name="start_date" 
                        value="{{ old('start_date') }}"
                        class="modal-input @error('start_date') error @enderror" 
                        required
                    >
                </div>

                <div class="modal-form-group">
                    <label for="modal_end_date">
                        <i class="fas fa-calendar-check"></i>
                        Date de fin *
                    </label>
                    <input 
                        type="datetime-local" 
                        id="modal_end_date" 
                        name="end_date" 
                        value="{{ old('end_date') }}"
                        class="modal-input @error('end_date') error @enderror" 
                        required
                    >
                </div>
            </div>

            <div class="modal-form-group">
                <label for="modal_location">
                    <i class="fas fa-map-marker-alt"></i>
                    Lieu *
                </label>
                <input 
                    type="text" 
                    id="modal_location" 
                    name="location" 
                    value="{{ old('location') }}"
                    class="modal-input @error('location') error @enderror" 
                    placeholder="Ex: Paris, France"
                    required
                >
            </div>

            <div class="modal-form-row">
                <div class="modal-form-group">
                            <label for="modal_price">
                                <i class="fas fa-coins"></i>
                                Prix (DH)
                            </label>
                    <input 
                        type="number" 
                        id="modal_price" 
                        name="price" 
                        value="{{ old('price') }}"
                        class="modal-input @error('price') error @enderror" 
                        placeholder="0.00"
                        step="0.01"
                        min="0"
                    >
                </div>

                <div class="modal-form-group">
                    <label for="modal_max_participants">
                        <i class="fas fa-users"></i>
                        Participants max
                    </label>
                    <input 
                        type="number" 
                        id="modal_max_participants" 
                        name="max_participants" 
                        value="{{ old('max_participants') }}"
                        class="modal-input @error('max_participants') error @enderror" 
                        min="1"
                    >
                </div>
            </div>

            <div class="modal-form-group">
                <label for="modal_image">
                    <i class="fas fa-image"></i>
                    Image de l'événement
                </label>
                <input 
                    type="file" 
                    id="modal_image" 
                    name="image" 
                    accept="image/*"
                    class="modal-file-input @error('image') error @enderror"
                    onchange="previewModalImage(this)"
                >
                <label for="modal_image" class="modal-file-label">
                    <i class="fas fa-upload"></i>
                    <span>Choisir une image</span>
                </label>
                <div id="modal-image-preview" class="modal-image-preview"></div>
            </div>

            <div class="modal-form-group">
                <label for="modal_status">
                    <i class="fas fa-toggle-on"></i>
                    Statut *
                </label>
                <div class="modal-status-selector">
                    <label class="modal-status-option">
                        <input type="radio" name="status" value="draft" {{ old('status', 'draft') === 'draft' ? 'checked' : '' }} required>
                        <div class="modal-status-card">
                            <i class="fas fa-edit"></i>
                            <span>Brouillon</span>
                        </div>
                    </label>
                    <label class="modal-status-option">
                        <input type="radio" name="status" value="published" {{ old('status') === 'published' ? 'checked' : '' }}>
                        <div class="modal-status-card">
                            <i class="fas fa-globe"></i>
                            <span>Publié</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="modal-btn-secondary" onclick="closeEventModal()">
                    Annuler
                </button>
                <button type="submit" class="modal-btn-primary">
                    <i class="fas fa-save"></i>
                    Créer l'événement
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewModalImage(input) {
        const preview = document.getElementById('modal-image-preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
        }
    }

    // Animation des cartes de statut dans la modal
    document.querySelectorAll('.modal-status-option input').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.modal-status-card').forEach(card => {
                card.classList.remove('selected');
            });
            if (this.checked) {
                this.closest('.modal-status-option').querySelector('.modal-status-card').classList.add('selected');
            }
        });
    });
</script>
