<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Utilisateur - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .btn-reserve-event {
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: var(--text-primary);
            border: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
        }

        .btn-reserve-event:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(99, 102, 241, 0.5);
        }

        .btn-reserve-event:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <!-- Curseur personnalisé -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar-user')

        <main class="main-content">
            <!-- Top Bar -->
            <header class="top-bar">
                <div class="top-bar-content">
                    <h2 class="page-title">Dashboard</h2>
                </div>
            </header>

            <div class="dashboard-content-wrapper">
                <!-- Welcome Section -->
                <div class="welcome-section" style="margin-bottom: 32px;">
                    <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 8px; color: var(--text-primary);">
                        Bienvenue, {{ Auth::user()->name }} !
                    </h1>
                    <p style="color: var(--text-secondary); font-size: 1.1rem;">
                        Découvrez et participez aux événements
                    </p>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid" style="margin-bottom: 32px;">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-primary">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $upcomingCount }}</h3>
                            <p>Événements à venir</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-success">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3>{{ $ticketsCount }}</h3>
                            <p>Billets réservés</p>
                        </div>
                    </div>
                </div>

                <!-- Events Section -->
                <div class="section-card">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-calendar-alt"></i>
                            Événements disponibles
                        </h2>
                    </div>

                    <div class="events-grid-full">
                        @forelse($events as $event)
                            <div class="event-card" data-event-id="{{ $event->id }}" data-event-title="{{ $event->title }}" data-event-description="{{ $event->description }}" data-event-start="{{ $event->start_date->format('d/m/Y à H:i') }}" data-event-end="{{ $event->end_date->format('d/m/Y à H:i') }}" data-event-location="{{ $event->location }}" data-event-price="{{ $event->price }}" data-event-image="{{ $event->image ? asset('storage/' . $event->image) : '' }}" data-event-creator="{{ $event->creator->name }}">
                                @if($event->image)
                                    <div class="event-image">
                                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}">
                                    </div>
                                @else
                                    <div class="event-image" style="background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-calendar-alt" style="font-size: 3rem; color: white; opacity: 0.5;"></i>
                                    </div>
                                @endif
                                
                                <div class="event-card-content">
                                    <div class="event-header">
                                        <h3 class="event-title">{{ $event->title }}</h3>
                                        <span class="event-status status-published">Publié</span>
                                    </div>
                                    
                                    <p class="event-description">{{ \Illuminate\Support\Str::limit($event->description, 100) }}</p>
                                    
                                    <div class="event-details">
                                        <span><i class="fas fa-calendar"></i> {{ $event->start_date->format('d/m/Y H:i') }}</span>
                                        <span><i class="fas fa-map-marker-alt"></i> {{ $event->location }}</span>
                                        @if($event->price)
                                            <span><i class="fas fa-coins"></i> {{ number_format($event->price, 2) }} DH</span>
                                        @else
                                            <span><i class="fas fa-gift"></i> Gratuit</span>
                                        @endif
                                    </div>
                                    
                                    <div class="event-actions" style="display: flex; gap: 8px; margin-top: 16px;">
                                        <button onclick="openEventDetailModal({{ $event->id }})" class="btn-icon" title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="{{ route('reservations.create', $event->id) }}" class="btn-reserve-event">
                                            <i class="fas fa-ticket-alt"></i>
                                            Réserver
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state-full">
                                <div class="empty-icon-wrapper">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <h3>Aucun événement disponible pour le moment</h3>
                                <p>Revenez bientôt pour découvrir nos prochains événements</p>
                            </div>
                        @endforelse
                    </div>

                    @if($events->hasPages())
                        <div class="pagination-wrapper">
                            {{ $events->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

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
                                <strong>Capacité maximale</strong>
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
                        <a href="#" id="reserveFromModalBtn" class="modal-btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fas fa-ticket-alt"></i>
                            Réserver un billet
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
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

            const hoverElements = document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary, .btn-create-event, .btn-filter, .btn-reserve-event');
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

        // Event Detail Modal Functions
        function openEventDetailModal(eventId) {
            const eventCard = document.querySelector(`[data-event-id="${eventId}"]`);
            
            if (!eventCard) {
                alert('Événement non trouvé');
                return;
            }

            const eventData = {
                id: eventCard.dataset.eventId,
                title: eventCard.dataset.eventTitle,
                description: eventCard.dataset.eventDescription,
                start: eventCard.dataset.eventStart,
                end: eventCard.dataset.eventEnd,
                location: eventCard.dataset.eventLocation,
                price: eventCard.dataset.eventPrice,
                image: eventCard.dataset.eventImage,
                creator: eventCard.dataset.eventCreator
            };

            document.getElementById('detail-title').textContent = eventData.title;
            document.getElementById('detail-description').textContent = eventData.description;
            document.getElementById('detail-start').textContent = eventData.start;
            document.getElementById('detail-end').textContent = eventData.end;
            document.getElementById('detail-location').textContent = eventData.location;
            document.getElementById('detail-creator').textContent = eventData.creator || 'Créateur';
            document.getElementById('detail-status').textContent = 'Publié';
            document.getElementById('detail-status').className = 'event-status status-published';

            if (eventData.price && parseFloat(eventData.price) > 0) {
                document.getElementById('detail-price').innerHTML = `<span class="price-amount">${parseFloat(eventData.price).toFixed(2)} DH</span>`;
                document.getElementById('detail-price').style.display = 'block';
            } else {
                document.getElementById('detail-price').innerHTML = `<span class="price-free">Gratuit</span>`;
                document.getElementById('detail-price').style.display = 'block';
            }

            if (eventData.image) {
                document.getElementById('detail-image').src = eventData.image;
                document.getElementById('detail-image-container').style.display = 'block';
            } else {
                document.getElementById('detail-image-container').style.display = 'none';
            }

            document.getElementById('eventDetailModal').dataset.eventId = eventId;
            document.getElementById('eventDetailModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Update reserve button link
            const reserveBtn = document.getElementById('reserveFromModalBtn');
            if (reserveBtn) {
                reserveBtn.href = `/events/${eventId}/reserve`;
            }
        }

        function closeEventDetailModal() {
            document.getElementById('eventDetailModal').classList.remove('active');
        }


        // Close modal on outside click
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('eventDetailModal');
            if (e.target === modal) {
                closeEventDetailModal();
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
    </script>
</body>
</html>
