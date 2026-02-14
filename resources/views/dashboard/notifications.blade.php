<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .notifications-page {
            padding: 32px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .notifications-header-page {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            margin-bottom: 32px;
        }

        .notifications-header-page h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .notifications-actions {
            display: flex;
            gap: 12px;
        }

        .btn-mark-all-read-page {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-mark-all-read-page:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(99, 102, 241, 0.5);
            color: rgba(255, 255, 255, 1);
        }

        .notifications-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card-notif {
            background: var(--glass-light);
            backdrop-filter: blur(20px);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
        }

        .stat-card-notif h3 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 8px 0;
        }

        .stat-card-notif p {
            color: var(--text-secondary);
            margin: 0;
            font-size: 0.9rem;
        }

        .notifications-container {
            background: var(--glass-light);
            backdrop-filter: blur(20px);
            border: 0.5px solid var(--glass-border);
            border-radius: 20px;
            padding: 24px;
        }

        .notifications-list-page {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .notification-item-page {
            display: flex;
            align-items: start;
            gap: 16px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.04);
            border: 0.5px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            transition: all 0.3s;
            position: relative;
            cursor: pointer;
        }

        .notification-item-page:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(99, 102, 241, 0.4);
            transform: translateX(4px);
        }

        .notification-item-page.unread {
            background: rgba(99, 102, 241, 0.12);
            border-color: rgba(99, 102, 241, 0.3);
        }

        .notification-item-page.unread::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, var(--primary), var(--accent));
            border-radius: 0 4px 4px 0;
        }

        .notification-icon-page {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #6366f1, #ec4899);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            flex-shrink: 0;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.4);
        }

        .notification-content-page {
            flex: 1;
            min-width: 0;
        }

        .notification-content-page h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.95);
            margin: 0 0 6px 0;
        }

        .notification-content-page p {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            margin: 0 0 8px 0;
            line-height: 1.5;
        }

        .notification-time-page {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.5);
        }

        .notification-actions-page {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-notification-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-notification-action:hover {
            background: rgba(236, 72, 153, 0.2);
            border-color: #ec4899;
            color: #ec4899;
        }

        .empty-state-notifications {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }

        .empty-state-notifications i {
            font-size: 4rem;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .empty-state-notifications h3 {
            font-size: 1.5rem;
            margin-bottom: 12px;
            color: var(--text-primary);
        }

        .pagination-wrapper {
            margin-top: 32px;
            display: flex;
            justify-content: center;
        }

        .pagination {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .pagination a,
        .pagination span {
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s;
        }

        .pagination a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary);
            color: var(--text-primary);
        }

        .pagination .active span {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-color: var(--primary);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Curseur personnalisé -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar')

        <main class="main-content">
            <div class="notifications-page">
                <div class="notifications-header-page">
                    <h1>Notifications</h1>
                    <div class="notifications-actions">
                        <button class="btn-mark-all-read-page" onclick="markAllAsRead()">
                            <i class="fas fa-check-double"></i>
                            Tout marquer comme lu
                        </button>
                    </div>
                </div>

                <div class="notifications-stats">
                    <div class="stat-card-notif">
                        <h3>{{ $unreadCount }}</h3>
                        <p>Non lues</p>
                    </div>
                    <div class="stat-card-notif">
                        <h3>{{ $notifications->total() }}</h3>
                        <p>Total</p>
                    </div>
                </div>

                <div class="notifications-container">
                    @if($notifications->count() > 0)
                        <div class="notifications-list-page" id="notificationsList">
                            @foreach($notifications as $notification)
                                <div class="notification-item-page {{ $notification->read ? '' : 'unread' }}" data-id="{{ $notification->id }}">
                                    <div class="notification-icon-page">
                                        <i class="{{ $notification->icon }}"></i>
                                    </div>
                                    <div class="notification-content-page">
                                        <h4>{{ $notification->title }}</h4>
                                        <p>{{ $notification->message }}</p>
                                        <span class="notification-time-page">{{ $notification->time_ago }}</span>
                                    </div>
                                    <div class="notification-actions-page">
                                        @if(!$notification->read)
                                            <button class="btn-notification-action" onclick="markAsRead({{ $notification->id }}, this)" title="Marquer comme lu">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                        <button class="btn-notification-action" onclick="deleteNotification({{ $notification->id }}, this)" title="Supprimer">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pagination-wrapper">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="empty-state-notifications">
                            <i class="fas fa-bell-slash"></i>
                            <h3>Aucune notification</h3>
                            <p>Vous n'avez pas encore de notifications</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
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

            const hoverElements = document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary, .btn-create-event, .btn-filter, .btn-notification');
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

        // Notifications functions
        function markAsRead(id, button) {
            fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = button.closest('.notification-item-page');
                    item.classList.remove('unread');
                    button.remove();
                    updateStats();
                }
            })
            .catch(error => console.error('Error:', error));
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
                    document.querySelectorAll('.notification-item-page.unread').forEach(item => {
                        item.classList.remove('unread');
                    });
                    document.querySelectorAll('.btn-notification-action').forEach(btn => {
                        if (btn.querySelector('.fa-check')) {
                            btn.remove();
                        }
                    });
                    updateStats();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function deleteNotification(id, button) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')) {
                return;
            }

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
                    const item = button.closest('.notification-item-page');
                    item.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => {
                        item.remove();
                        updateStats();
                        if (document.querySelectorAll('.notification-item-page').length === 0) {
                            location.reload();
                        }
                    }, 300);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        function updateStats() {
            fetch('/notifications/unread-count')
                .then(response => response.json())
                .then(data => {
                    document.querySelector('.stat-card-notif h3').textContent = data.count;
                })
                .catch(error => console.error('Error:', error));
        }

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
