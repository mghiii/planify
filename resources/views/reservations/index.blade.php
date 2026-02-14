<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes réservations - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar-user')

        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-content">
                    <h2 class="page-title">Mes réservations</h2>
                </div>
            </header>

            <div class="dashboard-content-wrapper">
                @if($reservations->count() > 0)
                    <div class="section-card">
                        <div class="events-grid-full">
                            @foreach($reservations as $reservation)
                                <div class="event-card">
                                    @if($reservation->event->image)
                                        <div class="event-image">
                                            <img src="{{ asset('storage/' . $reservation->event->image) }}" alt="{{ $reservation->event->title }}">
                                        </div>
                                    @else
                                        <div class="event-image" style="background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-calendar-alt" style="font-size: 3rem; color: white; opacity: 0.5;"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="event-card-content">
                                        <div class="event-header">
                                            <h3 class="event-title">{{ $reservation->event->title }}</h3>
                                            <span class="event-status status-{{ $reservation->status }}">
                                                @if($reservation->status === 'confirmed')
                                                    Confirmé
                                                @elseif($reservation->status === 'pending')
                                                    En attente
                                                @else
                                                    Annulé
                                                @endif
                                            </span>
                                        </div>
                                        
                                        <div class="event-details">
                                            <span><i class="fas fa-calendar"></i> {{ $reservation->event->start_date->format('d/m/Y H:i') }}</span>
                                            <span><i class="fas fa-map-marker-alt"></i> {{ $reservation->event->location }}</span>
                                            <span><i class="fas fa-ticket-alt"></i> {{ $reservation->quantity }} billet(s)</span>
                                            <span><i class="fas fa-coins"></i> {{ number_format($reservation->total_price, 2) }} DH</span>
                                        </div>
                                        
                                        <div class="event-actions" style="display: flex; gap: 8px; margin-top: 16px;">
                                            <a href="{{ route('reservations.show', $reservation->id) }}" class="btn-icon" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($reservation->status !== 'cancelled')
                                                <form action="{{ route('reservations.cancel', $reservation->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn-icon" title="Annuler" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon btn-icon-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette réservation ? Cette action est irréversible.')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($reservations->hasPages())
                            <div class="pagination-wrapper">
                                {{ $reservations->links() }}
                            </div>
                        @endif
                    </div>
                @else
                    <div class="section-card">
                        <div class="empty-state-full">
                            <div class="empty-icon-wrapper">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                            <h3>Vous n'avez pas encore de réservations</h3>
                            <p>Réservez des billets pour les événements disponibles</p>
                            <a href="{{ route('user.dashboard') }}" class="btn-primary btn-empty-state">
                                <i class="fas fa-calendar"></i>
                                <span>Voir les événements</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>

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
            document.querySelectorAll('a, button').forEach(el => {
                el.addEventListener('mouseenter', () => { cursor.classList.add('hover'); cursorDot.classList.add('hover'); });
                el.addEventListener('mouseleave', () => { cursor.classList.remove('hover'); cursorDot.classList.remove('hover'); });
            });
        }
    </script>
</body>
</html>
