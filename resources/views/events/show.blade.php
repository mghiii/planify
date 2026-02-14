<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="dashboard-nav">
        <div class="nav-content">
            <h1 class="nav-logo">PLANIFY</h1>
            <div class="nav-user">
                <a href="{{ route('creator.dashboard') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                @auth
                    @if(Auth::user()->isCreator() && $event->creator_id === Auth::id())
                        <a href="{{ route('events.edit', $event) }}" class="btn-secondary">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Déconnexion</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="event-detail">
            @if($event->image)
                <div class="event-detail-image">
                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}">
                </div>
            @endif

            <div class="event-detail-content">
                <div class="event-detail-header">
                    <div>
                        <h1>{{ $event->title }}</h1>
                        <span class="event-status status-{{ $event->status }}">{{ $event->status }}</span>
                    </div>
                    @if($event->price)
                        <div class="event-price">
                            <span class="price-amount">{{ number_format($event->price, 2) }} DH</span>
                        </div>
                    @else
                        <div class="event-price">
                            <span class="price-free">Gratuit</span>
                        </div>
                    @endif
                </div>

                <div class="event-detail-info">
                    <div class="info-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <strong>Date de début</strong>
                            <p>{{ $event->start_date->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-calendar-check"></i>
                        <div>
                            <strong>Date de fin</strong>
                            <p>{{ $event->end_date->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Lieu</strong>
                            <p>{{ $event->location }}</p>
                        </div>
                    </div>
                    @if($event->max_participants)
                        <div class="info-item">
                            <i class="fas fa-users"></i>
                            <div>
                                <strong>Participants maximum</strong>
                                <p>{{ $event->max_participants }} personnes</p>
                            </div>
                        </div>
                    @endif
                    <div class="info-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <strong>Créateur</strong>
                            <p>{{ $event->creator->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="event-detail-description">
                    <h3>Description</h3>
                    <p>{{ $event->description }}</p>
                </div>

                @auth
                    @if(Auth::user()->isUser())
                        <div class="event-detail-actions">
                            <button class="btn-primary btn-large">
                                <i class="fas fa-ticket-alt"></i>
                                Réserver un billet
                            </button>
                        </div>
                    @endif
                @else
                    <div class="event-detail-actions">
                        <a href="{{ route('login') }}" class="btn-primary btn-large">
                            <i class="fas fa-sign-in-alt"></i>
                            Se connecter pour réserver
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <style>
        .event-detail {
            background: var(--glass-light);
            backdrop-filter: blur(20px) saturate(180%);
            border: 0.5px solid var(--glass-border);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: var(--shadow-ios-lg);
        }

        .event-detail-image {
            width: 100%;
            height: 400px;
            overflow: hidden;
        }

        .event-detail-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .event-detail-content {
            padding: 40px;
        }

        .event-detail-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 0.5px solid var(--glass-border);
        }

        .event-detail-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .event-price {
            text-align: right;
        }

        .price-amount {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .price-free {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--accent);
        }

        .event-detail-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .info-item {
            display: flex;
            align-items: start;
            gap: 16px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 16px;
            border: 0.5px solid var(--glass-border);
        }

        .info-item i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-top: 4px;
        }

        .info-item strong {
            display: block;
            color: var(--text-primary);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-item p {
            color: var(--text-secondary);
            font-size: 1rem;
            margin: 0;
        }

        .event-detail-description {
            margin-bottom: 32px;
            padding: 24px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 16px;
            border: 0.5px solid var(--glass-border);
        }

        .event-detail-description h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 16px;
        }

        .event-detail-description p {
            color: var(--text-secondary);
            line-height: 1.8;
            font-size: 1rem;
            white-space: pre-wrap;
        }

        .event-detail-actions {
            text-align: center;
            padding-top: 32px;
            border-top: 0.5px solid var(--glass-border);
        }

        .btn-large {
            padding: 16px 48px;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .event-detail-header {
                flex-direction: column;
                gap: 16px;
            }

            .event-detail-content {
                padding: 24px;
            }

            .event-detail-image {
                height: 250px;
            }
        }
    </style>
</body>
</html>
