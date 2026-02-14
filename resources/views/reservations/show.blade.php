<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la réservation - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .reservation-detail-container {
            max-width: 100%;
            width: 100%;
            margin: 0;
            padding: 32px 40px;
        }

        .reservation-detail-card {
            background: var(--glass-light);
            backdrop-filter: blur(30px) saturate(180%);
            border: 0.5px solid var(--glass-border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow-ios-lg);
            width: 100%;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reservation-header-detail {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 28px;
            border-bottom: 0.5px solid var(--glass-border);
        }

        .reservation-header-detail h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
            background: linear-gradient(135deg, var(--text-primary), var(--text-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .reservation-header-detail p {
            color: var(--text-secondary);
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .reservation-status-badge {
            padding: 10px 20px;
            border-radius: 16px;
            font-weight: 700;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s;
        }

        .reservation-status-badge:hover {
            transform: scale(1.05);
        }

        .status-confirmed {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(34, 197, 94, 0.15));
            color: #22c55e;
            border: 0.5px solid rgba(34, 197, 94, 0.4);
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.3);
        }

        .status-pending {
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.2), rgba(251, 191, 36, 0.15));
            color: #fbbf24;
            border: 0.5px solid rgba(251, 191, 36, 0.4);
            box-shadow: 0 0 20px rgba(251, 191, 36, 0.3);
        }

        .status-cancelled {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.15));
            color: #ef4444;
            border: 0.5px solid rgba(239, 68, 68, 0.4);
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
        }

        .detail-section {
            margin-bottom: 40px;
        }

        .detail-section h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .detail-section h3::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-item {
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .detail-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: left 0.5s;
        }

        .detail-item:hover::before {
            left: 100%;
        }

        .detail-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.2);
        }

        .detail-item-label {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .detail-item-value {
            font-size: 1.15rem;
            color: var(--text-primary);
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
        }

        .detail-item-value i {
            color: var(--primary);
            margin-right: 8px;
        }

        .event-info-card {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(236, 72, 153, 0.15));
            border: 0.5px solid rgba(99, 102, 241, 0.3);
            border-radius: 20px;
            padding: 28px;
            margin-top: 32px;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
        }

        .event-info-card:hover {
            border-color: var(--primary);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3);
        }

        .event-info-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .event-info-card h3 i {
            color: var(--primary);
        }

        .event-info-card h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 20px;
        }

        .event-info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-secondary);
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            margin-bottom: 12px;
            transition: all 0.3s;
        }

        .event-info-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
        }

        .event-info-item i {
            color: var(--primary);
            font-size: 1.1rem;
            width: 20px;
        }

        .notes-section {
            background: rgba(255, 255, 255, 0.03);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            padding: 20px;
            margin-top: 20px;
        }

        .notes-section h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notes-section h3 i {
            color: var(--primary);
        }

        .notes-section p {
            color: var(--text-secondary);
            line-height: 1.6;
            font-size: 1rem;
        }

        .action-buttons {
            display: flex;
            gap: 16px;
            margin-top: 40px;
            padding-top: 32px;
            border-top: 0.5px solid var(--glass-border);
        }

        .btn-action {
            padding: 14px 28px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .btn-action::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }

        .btn-action:hover::before {
            left: 100%;
        }

        .btn-secondary-action {
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            color: var(--text-primary);
        }

        .btn-secondary-action:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.3);
        }

        .btn-danger-action {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(239, 68, 68, 0.15));
            border: 0.5px solid rgba(239, 68, 68, 0.4);
            color: #ef4444;
        }

        .btn-danger-action:hover {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.3), rgba(239, 68, 68, 0.25));
            border-color: #ef4444;
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(239, 68, 68, 0.4);
            color: white;
        }

        .btn-danger-action:hover i {
            transform: rotate(90deg);
        }

        .btn-action i {
            transition: transform 0.3s;
        }

        .main-content {
            width: 100%;
            padding: 0;
        }

        @media (max-width: 768px) {
            .reservation-detail-container {
                padding: 20px;
            }

            .reservation-detail-card {
                padding: 24px;
            }

            .reservation-header-detail {
                flex-direction: column;
                gap: 16px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-action {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar-user')

        <main class="main-content" style="width: 100%; padding: 0;">
            <div class="reservation-detail-container" style="width: 100%; max-width: 100%;">
                <div class="reservation-detail-card">
                    <div class="reservation-header-detail">
                        <div>
                            <h1>Réservation #{{ $reservation->id }}</h1>
                            <p>
                                <i class="fas fa-clock"></i>
                                Créée le {{ $reservation->created_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                        <span class="reservation-status-badge status-{{ $reservation->status }}">
                            @if($reservation->status === 'confirmed')
                                <i class="fas fa-check-circle"></i>
                                Confirmée
                            @elseif($reservation->status === 'pending')
                                <i class="fas fa-hourglass-half"></i>
                                En attente
                            @else
                                <i class="fas fa-times-circle"></i>
                                Annulée
                            @endif
                        </span>
                    </div>

                    <div class="detail-section">
                        <h3>Détails de la réservation</h3>
                        <div class="detail-grid">
                            <div class="detail-item">
                                <div class="detail-item-label">
                                    <i class="fas fa-ticket-alt"></i>
                                    Quantité
                                </div>
                                <div class="detail-item-value">{{ $reservation->quantity }} billet(s)</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-item-label">
                                    <i class="fas fa-tag"></i>
                                    Prix unitaire
                                </div>
                                <div class="detail-item-value">{{ number_format($reservation->event->price ?? 0, 2) }} DH</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-item-label">
                                    <i class="fas fa-calculator"></i>
                                    Total
                                </div>
                                <div class="detail-item-value" style="color: var(--primary); font-size: 1.35rem; background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                    {{ number_format($reservation->total_price, 2) }} DH
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-item-label">
                                    <i class="fas fa-credit-card"></i>
                                    Méthode de paiement
                                </div>
                                <div class="detail-item-value">
                                    @if($reservation->payment_method === 'cash')
                                        <i class="fas fa-money-bill-wave"></i> Espèces
                                    @elseif($reservation->payment_method === 'card')
                                        <i class="fas fa-credit-card"></i> Carte
                                    @else
                                        <i class="fas fa-globe"></i> En ligne
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="event-info-card">
                        <h3>
                            <i class="fas fa-calendar-check"></i>
                            Événement
                        </h3>
                        <h2>{{ $reservation->event->title }}</h2>
                        <div>
                            <div class="event-info-item">
                                <i class="fas fa-calendar"></i>
                                <span>{{ $reservation->event->start_date->format('d/m/Y à H:i') }}</span>
                            </div>
                            <div class="event-info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $reservation->event->location }}</span>
                            </div>
                        </div>
                    </div>

                    @if($reservation->notes)
                        <div class="notes-section">
                            <h3>
                                <i class="fas fa-sticky-note"></i>
                                Notes
                            </h3>
                            <p>{{ $reservation->notes }}</p>
                        </div>
                    @endif

                    <div class="action-buttons">
                        <a href="{{ route('user.tickets') }}" class="btn-action btn-secondary-action">
                            <i class="fas fa-arrow-left"></i>
                            Retour
                        </a>
                        @if($reservation->status !== 'cancelled')
                            <form action="{{ route('reservations.cancel', $reservation->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-action btn-danger-action" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')">
                                    <i class="fas fa-times"></i>
                                    Annuler la réservation
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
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
