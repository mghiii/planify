<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion des Réservations - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar-admin')
        
        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-content">
                    <h2 class="page-title">Gestion des Réservations</h2>
                </div>
            </header>
            
            <div class="dashboard-content-wrapper">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Filters -->
                <div class="section-card filters-section">
                    <form method="GET" action="{{ route('admin.reservations') }}" class="filters-bar">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" placeholder="Rechercher par nom, email ou événement..." value="{{ request('search') }}">
                        </div>
                        <select name="status" class="filter-select">
                            <option value="">Tous les statuts</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                        </select>
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i>
                            Filtrer
                        </button>
                        @if(request('search') || request('status'))
                            <a href="{{ route('admin.reservations') }}" class="btn-filter" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.3); color: #ef4444;">
                                <i class="fas fa-times"></i>
                                Réinitialiser
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Reservations Table -->
                <div class="section-card">
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Événement</th>
                                    <th>Participant</th>
                                    <th>Quantité</th>
                                    <th>Prix total</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservations as $reservation)
                                    <tr>
                                        <td>
                                            <span class="reservation-id">#{{ $reservation->id }}</span>
                                        </td>
                                        <td>
                                            <div class="event-cell">
                                                @if($reservation->event->image)
                                                    <img src="{{ asset('storage/' . $reservation->event->image) }}" alt="{{ $reservation->event->title }}" class="event-thumbnail-table">
                                                @else
                                                    <div class="event-thumbnail-placeholder-table">
                                                        <i class="fas fa-calendar"></i>
                                                    </div>
                                                @endif
                                                <div class="event-info-cell">
                                                    <span class="event-title-table">{{ $reservation->event->title }}</span>
                                                    <span class="event-description-table">{{ $reservation->event->location }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="user-cell">
                                                <div class="user-avatar-small">{{ strtoupper(substr($reservation->user->name, 0, 2)) }}</div>
                                                <div class="user-info-cell">
                                                    <span>{{ $reservation->user->name }}</span>
                                                    <span class="user-email-cell">{{ $reservation->user->email }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="quantity-badge">{{ $reservation->quantity }}</span>
                                        </td>
                                        <td>
                                            <span class="price-badge">{{ number_format($reservation->total_price, 2) }} DH</span>
                                        </td>
                                        <td>{{ $reservation->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <select class="status-select status-{{ $reservation->status }}" onchange="updateReservationStatus({{ $reservation->id }}, this.value)">
                                                <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                                                <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                                <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                            </select>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-icon btn-icon-danger" onclick="deleteReservation({{ $reservation->id }})" title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">
                                            <div style="text-align: center; padding: 60px 20px;">
                                                <div style="width: 80px; height: 80px; margin: 0 auto 20px; border-radius: 50%; background: rgba(99, 102, 241, 0.1); display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-ticket-alt" style="font-size: 2.5rem; color: var(--primary); opacity: 0.6;"></i>
                                                </div>
                                                <h3 style="font-family: 'Poppins', sans-serif; font-size: 1.2rem; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">Aucune réservation trouvée</h3>
                                                <p style="font-size: 0.95rem; color: var(--text-secondary);">Essayez de modifier vos critères de recherche</p>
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
        .reservation-id {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        .quantity-badge {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
            border: 0.5px solid rgba(99, 102, 241, 0.3);
        }
        
        .user-info-cell {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .user-email-cell {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }
        
        /* Reuse styles from admin-events */
        .filters-section {
            margin-bottom: 24px;
            animation: fadeInUp 0.5s ease;
        }
        
        .section-card {
            background: var(--glass-light);
            backdrop-filter: blur(30px) saturate(180%);
            border: 0.5px solid var(--glass-border);
            border-radius: 24px;
            padding: 32px;
            box-shadow: var(--shadow-ios-lg);
            animation: fadeInUp 0.6s ease;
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
        
        .filters-bar {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .search-box {
            flex: 1;
            min-width: 280px;
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .search-box i {
            position: absolute;
            left: 18px;
            color: var(--text-secondary);
            font-size: 0.95rem;
            z-index: 1;
        }
        
        .search-box input {
            width: 100%;
            padding: 14px 18px 14px 48px;
            background: rgba(255, 255, 255, 0.06);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
            transform: translateY(-1px);
        }
        
        .filter-select {
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.06);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            cursor: pointer;
            transition: all 0.3s;
            min-width: 160px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23b0b0b0' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
        }
        
        .filter-select:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }
        
        .btn-filter {
            padding: 14px 24px;
            background: rgba(255, 255, 255, 0.08);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
        }
        
        .btn-filter:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 16px;
            scrollbar-width: thin;
            scrollbar-color: rgba(99, 102, 241, 0.3) rgba(255, 255, 255, 0.05);
        }
        
        .table-container::-webkit-scrollbar {
            height: 8px;
        }
        
        .table-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            margin: 4px 0;
        }
        
        .table-container::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.4), rgba(236, 72, 153, 0.4));
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .table-container::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.6), rgba(236, 72, 153, 0.6));
            box-shadow: 0 0 8px rgba(99, 102, 241, 0.4);
        }
        
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .data-table thead {
            background: rgba(255, 255, 255, 0.03);
        }
        
        .data-table th {
            padding: 18px 20px;
            text-align: left;
            font-family: 'Poppins', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 0.5px solid var(--glass-border);
        }
        
        .data-table tbody tr {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 0.5px solid rgba(255, 255, 255, 0.05);
        }
        
        .data-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.04);
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .data-table td {
            padding: 20px;
            font-size: 0.95rem;
            color: var(--text-primary);
        }
        
        .event-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        
        .event-thumbnail-table {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            object-fit: cover;
            border: 0.5px solid var(--glass-border);
        }
        
        .event-thumbnail-placeholder-table {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0.5px solid var(--glass-border);
        }
        
        .event-thumbnail-placeholder-table i {
            color: white;
            font-size: 1.2rem;
            opacity: 0.7;
        }
        
        .event-info-cell {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .event-title-table {
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            color: var(--text-primary);
            font-size: 0.95rem;
        }
        
        .event-description-table {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }
        
        .user-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .user-avatar-small {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .price-badge {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
            border: 0.5px solid rgba(34, 197, 94, 0.3);
        }
        
        .status-select {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 0.5px solid;
            background: transparent;
            color: inherit;
            cursor: pointer;
            transition: all 0.3s;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath fill='%23b0b0b0' d='M5 7L1 3h8z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            padding-right: 28px;
        }
        
        .status-select.status-confirmed {
            background-color: rgba(34, 197, 94, 0.15);
            color: #22c55e;
            border-color: rgba(34, 197, 94, 0.3);
        }
        
        .status-select.status-pending {
            background-color: rgba(251, 191, 36, 0.15);
            color: #fbbf24;
            border-color: rgba(251, 191, 36, 0.3);
        }
        
        .status-select.status-cancelled {
            background-color: rgba(239, 68, 68, 0.15);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.3);
        }
        
        .status-select:hover {
            opacity: 0.8;
            transform: translateY(-1px);
        }
        
        .status-select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 0.5px solid var(--glass-border);
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-icon:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.2);
            color: var(--text-primary);
        }
        
        .btn-icon:active {
            background: rgba(255, 255, 255, 0.08);
            transform: scale(0.98);
        }
        
        .btn-icon-danger {
            background: rgba(239, 68, 68, 0.12);
            border-color: rgba(239, 68, 68, 0.25);
            color: #ef4444;
        }
        
        .btn-icon-danger:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.35);
            color: #ef4444;
        }
        
        .btn-icon-danger:active {
            background: rgba(239, 68, 68, 0.15);
            transform: scale(0.98);
        }
        
        @media (max-width: 768px) {
            .filters-bar {
                flex-direction: column;
            }
            
            .search-box {
                width: 100%;
            }
            
            .filter-select {
                width: 100%;
            }
            
            .btn-filter {
                width: 100%;
                justify-content: center;
            }
            
            .table-container {
                overflow-x: scroll;
            }
            
            .data-table {
                min-width: 1200px;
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
            document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], select').forEach(el => {
                el.addEventListener('mouseenter', () => { cursor.classList.add('hover'); cursorDot.classList.add('hover'); });
                el.addEventListener('mouseleave', () => { cursor.classList.remove('hover'); cursorDot.classList.remove('hover'); });
            });
        }
        
        // Update Reservation Status
        async function updateReservationStatus(reservationId, status) {
            try {
                const response = await fetch(`/admin/reservations/${reservationId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: status })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Update the select class
                    const select = event.target;
                    select.className = `status-select status-${status}`;
                    
                    // Show success message
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success';
                    alert.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 10000; animation: slideInRight 0.3s ease;';
                    alert.innerHTML = '<i class="fas fa-check-circle"></i> Statut mis à jour avec succès';
                    document.body.appendChild(alert);
                    
                    setTimeout(() => {
                        alert.style.animation = 'slideOutRight 0.3s ease';
                        setTimeout(() => alert.remove(), 300);
                    }, 3000);
                } else {
                    alert(data.message || 'Erreur lors de la mise à jour');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Erreur lors de la mise à jour du statut');
            }
        }
        
        // Delete Reservation
        async function deleteReservation(id) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette réservation ? Cette action est irréversible.')) {
                return;
            }
            
            try {
                const response = await fetch(`/admin/reservations/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Erreur lors de la suppression');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Erreur lors de la suppression');
            }
        }
        
        // Add animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
