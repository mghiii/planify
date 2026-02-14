<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Planify</title>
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
                    <h2 class="page-title">Profil</h2>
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

                <div class="profile-container">
                    <!-- Profile Header -->
                    <div class="profile-header-card">
                        <div class="profile-avatar-section">
                            <div class="profile-avatar-large">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                            <button class="btn-change-avatar" onclick="document.getElementById('avatarInput').click()">
                                <i class="fas fa-camera"></i>
                            </button>
                            <input type="file" id="avatarInput" accept="image/*" style="display: none;">
                        </div>
                        <div class="profile-info-header">
                            <h2>{{ Auth::user()->name }}</h2>
                            <p class="profile-email">{{ Auth::user()->email }}</p>
                            <div class="profile-badge">
                                <i class="fas fa-user-tag"></i>
                                <span>{{ ucfirst(Auth::user()->role) }}</span>
                            </div>
                        </div>
                        <div class="profile-stats-header">
                            <div class="profile-stat-item">
                                <span class="stat-value">{{ Auth::user()->events()->count() }}</span>
                                <span class="stat-label">Événements</span>
                            </div>
                            <div class="profile-stat-item">
                                <span class="stat-value">0</span>
                                <span class="stat-label">Participants</span>
                            </div>
                            <div class="profile-stat-item">
                                <span class="stat-value">{{ Auth::user()->created_at->format('Y') }}</span>
                                <span class="stat-label">Membre depuis</span>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Sections -->
                    <div class="profile-sections-grid">
                        <!-- Personal Information -->
                        <div class="profile-section-card">
                            <div class="section-header">
                                <h3>
                                    <i class="fas fa-user"></i>
                                    Informations personnelles
                                </h3>
                            </div>
                            <form method="POST" action="{{ route('creator.profile.update') }}" class="profile-form">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group">
                                    <label for="name">
                                        <i class="fas fa-user"></i>
                                        Nom complet
                                    </label>
                                    <input 
                                        type="text" 
                                        id="name" 
                                        name="name" 
                                        value="{{ old('name', Auth::user()->name) }}"
                                        class="form-input @error('name') error @enderror" 
                                        required
                                    >
                                    @error('name')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email">
                                        <i class="fas fa-envelope"></i>
                                        Email
                                    </label>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        value="{{ old('email', Auth::user()->email) }}"
                                        class="form-input @error('email') error @enderror" 
                                        required
                                    >
                                    @error('email')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-primary">
                                        <i class="fas fa-save"></i>
                                        Enregistrer les modifications
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Change Password -->
                        <div class="profile-section-card">
                            <div class="section-header">
                                <h3>
                                    <i class="fas fa-lock"></i>
                                    Changer le mot de passe
                                </h3>
                            </div>
                            <form method="POST" action="{{ route('creator.profile.password') }}" class="profile-form">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group">
                                    <label for="current_password">
                                        <i class="fas fa-key"></i>
                                        Mot de passe actuel
                                    </label>
                                    <input 
                                        type="password" 
                                        id="current_password" 
                                        name="current_password" 
                                        class="form-input @error('current_password') error @enderror" 
                                        required
                                    >
                                    @error('current_password')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">
                                        <i class="fas fa-lock"></i>
                                        Nouveau mot de passe
                                    </label>
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password" 
                                        class="form-input @error('password') error @enderror" 
                                        required
                                    >
                                    @error('password')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">
                                        <i class="fas fa-lock"></i>
                                        Confirmer le mot de passe
                                    </label>
                                    <input 
                                        type="password" 
                                        id="password_confirmation" 
                                        name="password_confirmation" 
                                        class="form-input" 
                                        required
                                    >
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-primary">
                                        <i class="fas fa-save"></i>
                                        Changer le mot de passe
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Account Statistics -->
                    <div class="profile-section-card">
                        <div class="section-header">
                            <h3>
                                <i class="fas fa-chart-bar"></i>
                                Statistiques du compte
                            </h3>
                        </div>
                        <div class="stats-grid-mini">
                            <div class="stat-mini-card">
                                <div class="stat-mini-icon stat-icon-primary">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <div class="stat-mini-content">
                                    <span class="stat-mini-value">{{ Auth::user()->events()->count() }}</span>
                                    <span class="stat-mini-label">Événements créés</span>
                                </div>
                            </div>
                            <div class="stat-mini-card">
                                <div class="stat-mini-icon stat-icon-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="stat-mini-content">
                                    <span class="stat-mini-value">{{ Auth::user()->events()->where('status', 'published')->count() }}</span>
                                    <span class="stat-mini-label">Événements publiés</span>
                                </div>
                            </div>
                            <div class="stat-mini-card">
                                <div class="stat-mini-icon stat-icon-warning">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div class="stat-mini-content">
                                    <span class="stat-mini-value">{{ Auth::user()->events()->where('status', 'draft')->count() }}</span>
                                    <span class="stat-mini-label">Brouillons</span>
                                </div>
                            </div>
                            <div class="stat-mini-card">
                                <div class="stat-mini-icon stat-icon-info">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-mini-content">
                                    <span class="stat-mini-value">0</span>
                                    <span class="stat-mini-label">Participants totaux</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <style>
        .profile-container {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .profile-header-card {
            background: var(--glass-light);
            backdrop-filter: blur(20px) saturate(180%);
            border: 0.5px solid var(--glass-border);
            border-radius: 24px;
            padding: 40px;
            display: flex;
            align-items: center;
            gap: 32px;
            box-shadow: var(--shadow-ios);
        }

        .profile-avatar-section {
            position: relative;
            flex-shrink: 0;
        }

        .profile-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            border: 4px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(99, 102, 241, 0.3);
        }

        .btn-change-avatar {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            border: 3px solid var(--bg-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .btn-change-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.6);
        }

        .profile-info-header {
            flex: 1;
        }

        .profile-info-header h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .profile-email {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin-bottom: 16px;
        }

        .profile-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(99, 102, 241, 0.15);
            border: 0.5px solid var(--primary);
            border-radius: 20px;
            color: var(--primary);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .profile-stats-header {
            display: flex;
            gap: 32px;
            flex-shrink: 0;
        }

        .profile-stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .profile-stat-item .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            font-family: 'Poppins', sans-serif;
            line-height: 1;
        }

        .profile-stat-item .stat-label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 8px;
        }

        .profile-sections-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .profile-section-card {
            background: var(--glass-light);
            backdrop-filter: blur(20px) saturate(180%);
            border: 0.5px solid var(--glass-border);
            border-radius: 24px;
            padding: 32px;
            box-shadow: var(--shadow-ios);
        }

        .profile-section-card .section-header {
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 0.5px solid var(--glass-border);
        }

        .profile-section-card .section-header h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-section-card .section-header i {
            color: var(--primary);
            font-size: 1.1rem;
        }

        .profile-form .form-group {
            margin-bottom: 20px;
        }

        .profile-form label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .profile-form label i {
            color: var(--primary);
            font-size: 0.9rem;
        }

        .profile-form .form-input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            color: var(--text-primary);
            font-size: 1rem;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            transition: all 0.3s;
        }

        .profile-form .form-input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .profile-form .form-input.error {
            border-color: var(--accent);
        }

        .error-message {
            display: block;
            color: var(--accent);
            font-size: 0.85rem;
            margin-top: 6px;
        }

        .profile-form .form-actions {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 0.5px solid var(--glass-border);
        }

        .btn-primary {
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: var(--text-primary);
            border: none;
            border-radius: 22px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(99, 102, 241, 0.5);
            background: linear-gradient(135deg, var(--primary-light), var(--accent-light));
        }

        .stats-grid-mini {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .stat-mini-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 0.5px solid var(--glass-border);
            border-radius: 16px;
            transition: all 0.3s;
        }

        .stat-mini-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .stat-mini-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
        }

        .stat-mini-content {
            display: flex;
            flex-direction: column;
        }

        .stat-mini-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            font-family: 'Poppins', sans-serif;
            line-height: 1;
        }

        .stat-mini-label {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        @media (max-width: 1024px) {
            .profile-sections-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .profile-header-card {
                flex-direction: column;
                text-align: center;
            }

            .profile-stats-header {
                width: 100%;
                justify-content: space-around;
            }

            .stats-grid-mini {
                grid-template-columns: 1fr;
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
            document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary').forEach(el => {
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

        // Avatar preview
        document.getElementById('avatarInput')?.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // TODO: Implement avatar upload
                    console.log('Avatar selected:', e.target.result);
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</body>
</html>
