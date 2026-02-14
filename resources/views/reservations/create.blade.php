<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Réserver - {{ $event->title }} - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .reservation-container {
            max-width: 100%;
            width: 100%;
            margin: 0;
            padding: 32px 40px;
        }

        .reservation-header {
            margin-bottom: 40px;
        }

        .reservation-header h1 {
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

        .reservation-header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        .reservation-content {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 40px;
            width: 100%;
        }

        .event-summary-card {
            background: var(--glass-light);
            backdrop-filter: blur(30px) saturate(180%);
            border: 0.5px solid var(--glass-border);
            border-radius: 24px;
            padding: 0;
            height: fit-content;
            position: sticky;
            top: 100px;
            overflow: hidden;
            box-shadow: var(--shadow-ios-lg);
            width: 100%;
        }

        .event-summary-image {
            width: 100%;
            height: 240px;
            overflow: hidden;
            position: relative;
        }

        .event-summary-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .event-summary-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60%;
            background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.8) 100%);
        }

        .event-summary-content {
            padding: 24px;
        }

        .event-summary-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 20px;
        }

        .event-summary-details {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 24px;
        }

        .event-summary-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-secondary);
            font-size: 0.95rem;
            padding: 12px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            transition: all 0.3s;
        }

        .event-summary-item:hover {
            background: rgba(255, 255, 255, 0.06);
        }

        .event-summary-item i {
            color: var(--primary);
            font-size: 1.1rem;
            width: 20px;
        }

        .event-summary-price {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-top: 20px;
            padding-top: 20px;
            border-top: 0.5px solid var(--glass-border);
            text-align: center;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .reservation-form-card {
            background: var(--glass-light);
            backdrop-filter: blur(30px) saturate(180%);
            border: 0.5px solid var(--glass-border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow-ios-lg);
            width: 100%;
        }

        .form-group {
            margin-bottom: 28px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 12px;
            font-size: 0.95rem;
            font-family: 'Poppins', sans-serif;
        }

        .form-label i {
            color: var(--primary);
            font-size: 0.9rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
            line-height: 1.6;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 16px;
            justify-content: center;
        }

        .quantity-btn {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .quantity-btn:hover:not(:disabled) {
            background: rgba(99, 102, 241, 0.2);
            border-color: var(--primary);
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .quantity-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .quantity-input {
            width: 100px;
            text-align: center;
            font-weight: 700;
            font-size: 1.2rem;
            padding: 14px;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .payment-method-option {
            padding: 20px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .payment-method-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }

        .payment-method-option:hover::before {
            left: 100%;
        }

        .payment-method-option:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        .payment-method-option input[type="radio"] {
            display: none;
        }

        .payment-method-option:has(input[type="radio"]:checked) {
            background: rgba(99, 102, 241, 0.2);
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.3);
        }

        .payment-method-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: var(--text-secondary);
            transition: all 0.3s;
            position: relative;
            z-index: 1;
        }

        .payment-method-option:has(input[type="radio"]:checked) .payment-method-label {
            color: var(--primary);
        }

        .payment-method-label i {
            font-size: 1.75rem;
            transition: transform 0.3s;
        }

        .payment-method-option:hover .payment-method-label i {
            transform: scale(1.1);
        }

        .total-summary {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(236, 72, 153, 0.15));
            border: 0.5px solid rgba(99, 102, 241, 0.3);
            border-radius: 20px;
            padding: 24px;
            margin-top: 28px;
            backdrop-filter: blur(10px);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 0.5px solid rgba(255, 255, 255, 0.1);
        }

        .total-row:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
            padding-top: 16px;
            border-top: 2px solid rgba(99, 102, 241, 0.3);
            font-size: 1.5rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
        }

        .total-row:last-child span:last-child {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-submit-reservation {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-top: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .btn-submit-reservation::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-submit-reservation:hover::before {
            left: 100%;
        }

        .btn-submit-reservation:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(99, 102, 241, 0.6);
        }

        .btn-submit-reservation:active {
            transform: translateY(-1px);
        }

        .available-spots {
            padding: 14px 18px;
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(34, 197, 94, 0.1));
            border: 0.5px solid rgba(34, 197, 94, 0.4);
            border-radius: 16px;
            color: #22c55e;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.2);
        }

        .available-spots i {
            font-size: 1.1rem;
        }

        .error-message {
            color: var(--accent);
            font-size: 0.85rem;
            margin-top: 6px;
            display: block;
        }

        .main-content {
            width: 100%;
            padding: 0;
            overflow-x: hidden;
        }
        
        .dashboard-layout {
            width: 100%;
        }

        @media (max-width: 1024px) {
            .reservation-content {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .event-summary-card {
                position: static;
            }

            .reservation-container {
                padding: 24px;
            }
        }

        @media (max-width: 768px) {
            .reservation-container {
                padding: 20px;
            }

            .reservation-header h1 {
                font-size: 2rem;
            }

            .payment-methods {
                grid-template-columns: 1fr;
            }

            .reservation-form-card {
                padding: 24px;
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
            <div class="reservation-container" style="width: 100%; max-width: 100%;">
                <div class="reservation-header">
                    <h1>Réserver un billet</h1>
                    <p style="color: var(--text-secondary);">Remplissez le formulaire ci-dessous pour réserver votre place</p>
                </div>

                <div class="reservation-content">
                    <!-- Formulaire de réservation -->
                    <div class="reservation-form-card">
                        @if($event->available_spots !== null)
                            <div class="available-spots">
                                <i class="fas fa-info-circle"></i>
                                <span>{{ $event->available_spots }} place(s) disponible(s)</span>
                            </div>
                        @endif

                        <form action="{{ route('reservations.store', $event->id) }}" method="POST" id="reservationForm">
                            @csrf

                            <div class="form-group">
                                <label class="form-label" for="quantity">
                                    <i class="fas fa-ticket-alt"></i>
                                    Nombre de billets
                                </label>
                                <div class="quantity-selector">
                                    <button type="button" class="quantity-btn" onclick="decreaseQuantity()" id="decreaseBtn">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity" id="quantity" class="form-input quantity-input" 
                                           value="1" min="1" max="{{ min(10, $event->available_spots ?? 10) }}" required>
                                    <button type="button" class="quantity-btn" onclick="increaseQuantity()" id="increaseBtn">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                @error('quantity')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-credit-card"></i>
                                    Méthode de paiement
                                </label>
                                <div class="payment-methods">
                                    <div class="payment-method-option">
                                        <input type="radio" name="payment_method" id="cash" value="cash" checked>
                                        <label for="cash" class="payment-method-label">
                                            <i class="fas fa-money-bill-wave"></i>
                                            <span>Espèces</span>
                                        </label>
                                    </div>
                                    <div class="payment-method-option">
                                        <input type="radio" name="payment_method" id="card" value="card">
                                        <label for="card" class="payment-method-label">
                                            <i class="fas fa-credit-card"></i>
                                            <span>Carte</span>
                                        </label>
                                    </div>
                                    <div class="payment-method-option">
                                        <input type="radio" name="payment_method" id="online" value="online">
                                        <label for="online" class="payment-method-label">
                                            <i class="fas fa-globe"></i>
                                            <span>En ligne</span>
                                        </label>
                                    </div>
                                </div>
                                @error('payment_method')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="notes">
                                    <i class="fas fa-sticky-note"></i>
                                    Notes (optionnel)
                                </label>
                                <textarea name="notes" id="notes" class="form-textarea" 
                                          placeholder="Ajoutez des informations supplémentaires si nécessaire..."></textarea>
                                @error('notes')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="total-summary">
                                <div class="total-row">
                                    <span>Prix unitaire</span>
                                    <span id="unitPrice">{{ number_format($event->price ?? 0, 2) }} DH</span>
                                </div>
                                <div class="total-row">
                                    <span>Quantité</span>
                                    <span id="quantityDisplay">1</span>
                                </div>
                                <div class="total-row">
                                    <span>Total</span>
                                    <span id="totalPrice">{{ number_format($event->price ?? 0, 2) }} DH</span>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit-reservation">
                                <i class="fas fa-check"></i>
                                Confirmer la réservation
                            </button>
                        </form>
                    </div>

                    <!-- Résumé de l'événement -->
                    <div class="event-summary-card">
                        @if($event->image)
                            <div class="event-summary-image">
                                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}">
                            </div>
                        @else
                            <div class="event-summary-image" style="background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-calendar-alt" style="font-size: 4rem; color: white; opacity: 0.3;"></i>
                            </div>
                        @endif
                        
                        <div class="event-summary-content">
                            <h2 class="event-summary-title">{{ $event->title }}</h2>
                            
                            <div class="event-summary-details">
                                <div class="event-summary-item">
                                    <i class="fas fa-calendar"></i>
                                    <span>{{ $event->start_date->format('d/m/Y à H:i') }}</span>
                                </div>
                                <div class="event-summary-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $event->location }}</span>
                                </div>
                                @if($event->max_participants)
                                    <div class="event-summary-item">
                                        <i class="fas fa-users"></i>
                                        <span>Capacité : {{ $event->max_participants }} personnes</span>
                                    </div>
                                @endif
                            </div>

                            <div class="event-summary-price">
                                @if($event->price)
                                    {{ number_format($event->price, 2) }} DH
                                @else
                                    Gratuit
                                @endif
                            </div>
                        </div>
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
            document.querySelectorAll('a, button, input, select, textarea').forEach(el => {
                el.addEventListener('mouseenter', () => { cursor.classList.add('hover'); cursorDot.classList.add('hover'); });
                el.addEventListener('mouseleave', () => { cursor.classList.remove('hover'); cursorDot.classList.remove('hover'); });
            });
        }

        const unitPrice = {{ $event->price ?? 0 }};
        const maxQuantity = {{ min(10, $event->available_spots ?? 10) }};
        const quantityInput = document.getElementById('quantity');
        const quantityDisplay = document.getElementById('quantityDisplay');
        const totalPrice = document.getElementById('totalPrice');

        function updateTotal() {
            const quantity = parseInt(quantityInput.value) || 1;
            const total = unitPrice * quantity;
            quantityDisplay.textContent = quantity;
            totalPrice.textContent = total.toFixed(2) + ' DH';
        }

        function increaseQuantity() {
            const current = parseInt(quantityInput.value) || 1;
            if (current < maxQuantity) {
                quantityInput.value = current + 1;
                updateTotal();
                updateButtons();
            }
        }

        function decreaseQuantity() {
            const current = parseInt(quantityInput.value) || 1;
            if (current > 1) {
                quantityInput.value = current - 1;
                updateTotal();
                updateButtons();
            }
        }

        function updateButtons() {
            const current = parseInt(quantityInput.value) || 1;
            document.getElementById('decreaseBtn').disabled = current <= 1;
            document.getElementById('increaseBtn').disabled = current >= maxQuantity;
        }

        quantityInput.addEventListener('input', function() {
            updateTotal();
            updateButtons();
        });
        quantityInput.addEventListener('change', function() {
            if (this.value < 1) this.value = 1;
            if (this.value > maxQuantity) this.value = maxQuantity;
            updateTotal();
            updateButtons();
        });
        
        // Initialize buttons state
        updateButtons();
    </script>
</body>
</html>
