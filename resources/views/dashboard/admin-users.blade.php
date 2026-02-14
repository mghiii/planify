<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gestion des Utilisateurs - Planify</title>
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
                    <h2 class="page-title">Gestion des Utilisateurs</h2>
                    <div class="top-bar-actions">
                        <button class="btn-create-event" onclick="openCreateUserModal()">
                            <i class="fas fa-plus"></i>
                            Créer un utilisateur
                        </button>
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

                <!-- Filters -->
                <div class="section-card filters-section">
                    <form method="GET" action="{{ route('admin.users') }}" class="filters-bar">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" placeholder="Rechercher par nom ou email..." value="{{ request('search') }}">
                        </div>
                        <select name="role" class="filter-select">
                            <option value="">Tous les rôles</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="creator" {{ request('role') == 'creator' ? 'selected' : '' }}>Créateur</option>
                            <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Utilisateur</option>
                        </select>
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i>
                            Filtrer
                        </button>
                        @if(request('search') || request('role'))
                            <a href="{{ route('admin.users') }}" class="btn-filter" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.3); color: #ef4444;">
                                <i class="fas fa-times"></i>
                                Réinitialiser
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Users Table -->
                <div class="section-card">
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Date d'inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td>
                                            <div class="user-cell">
                                                <div class="user-avatar-small">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                                                <span>{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="role-badge role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                                        </td>
                                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-icon" onclick="openEditUserModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->role }}')" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                @if($user->id !== Auth::id())
                                                    <button class="btn-icon btn-icon-danger" onclick="deleteUser({{ $user->id }})" title="Supprimer">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
                                            <div style="text-align: center; padding: 60px 20px;">
                                                <div style="width: 80px; height: 80px; margin: 0 auto 20px; border-radius: 50%; background: rgba(99, 102, 241, 0.1); display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user-slash" style="font-size: 2.5rem; color: var(--primary); opacity: 0.6;"></i>
                                                </div>
                                                <h3 style="font-family: 'Poppins', sans-serif; font-size: 1.2rem; font-weight: 600; color: var(--text-primary); margin-bottom: 8px;">Aucun utilisateur trouvé</h3>
                                                <p style="font-size: 0.95rem; color: var(--text-secondary);">Essayez de modifier vos critères de recherche</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($users->hasPages())
                        <div class="pagination-wrapper" style="margin-top: 24px;">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Create User Modal -->
    <div id="createUserModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h2>Créer un nouvel utilisateur</h2>
                <button class="modal-close" onclick="closeCreateUserModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="createUserForm" class="modal-form">
                @csrf
                <div class="modal-form-group">
                    <label><i class="fas fa-user"></i> Nom *</label>
                    <input type="text" name="name" required class="modal-input">
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-envelope"></i> Email *</label>
                    <input type="email" name="email" required class="modal-input">
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-lock"></i> Mot de passe *</label>
                    <input type="password" name="password" required class="modal-input" minlength="8">
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-user-tag"></i> Rôle *</label>
                    <select name="role" required class="modal-input">
                        <option value="user">Utilisateur</option>
                        <option value="creator">Créateur</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeCreateUserModal()" class="modal-btn-secondary">Annuler</button>
                    <button type="submit" class="modal-btn-primary">Créer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal-overlay">
        <div class="modal-container">
            <div class="modal-header">
                <h2>Modifier l'utilisateur</h2>
                <button class="modal-close" onclick="closeEditUserModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editUserForm" class="modal-form">
                @csrf
                @method('PUT')
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="modal-form-group">
                    <label><i class="fas fa-user"></i> Nom *</label>
                    <input type="text" name="name" id="edit_user_name" required class="modal-input">
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-envelope"></i> Email *</label>
                    <input type="email" name="email" id="edit_user_email" required class="modal-input">
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-lock"></i> Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                    <input type="password" name="password" class="modal-input" minlength="8">
                </div>
                <div class="modal-form-group">
                    <label><i class="fas fa-user-tag"></i> Rôle *</label>
                    <select name="role" id="edit_user_role" required class="modal-input">
                        <option value="user">Utilisateur</option>
                        <option value="creator">Créateur</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeEditUserModal()" class="modal-btn-secondary">Annuler</button>
                    <button type="submit" class="modal-btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Section Card Enhanced */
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
        
        /* Filters Bar Enhanced */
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
        
        .search-box input::placeholder {
            color: var(--text-secondary);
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
            position: relative;
            overflow: hidden;
        }
        
        .btn-filter::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
        }
        
        .btn-filter:hover::before {
            left: 100%;
        }
        
        .btn-filter:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        
        /* Table Enhanced */
        .table-container {
            overflow-x: auto;
            border-radius: 16px;
            scrollbar-width: thin;
            scrollbar-color: rgba(99, 102, 241, 0.3) rgba(255, 255, 255, 0.05);
        }
        
        /* Custom Scrollbar for Table Container */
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
        
        /* Firefox Scrollbar */
        .table-container {
            scrollbar-width: thin;
            scrollbar-color: rgba(99, 102, 241, 0.4) rgba(255, 255, 255, 0.03);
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
        
        .data-table th:first-child {
            border-top-left-radius: 16px;
        }
        
        .data-table th:last-child {
            border-top-right-radius: 16px;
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
        
        .data-table tbody tr:last-child {
            border-bottom: none;
        }
        
        .data-table td {
            padding: 20px;
            font-size: 0.95rem;
            color: var(--text-primary);
        }
        
        /* User Cell Enhanced */
        .user-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        
        .user-avatar-small {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .user-avatar-small::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: rotate(45deg);
            transition: all 0.5s;
        }
        
        .data-table tbody tr:hover .user-avatar-small::before {
            animation: shine 0.5s;
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        
        .data-table tbody tr:hover .user-avatar-small {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.6);
        }
        
        .user-cell span {
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
        }
        
        /* Role Badge Enhanced */
        .role-badge {
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .role-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .role-badge:hover::before {
            left: 100%;
        }
        
        .role-badge.role-admin {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(99, 102, 241, 0.15));
            color: #818cf8;
            border: 0.5px solid rgba(99, 102, 241, 0.3);
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
        }
        
        .role-badge.role-admin:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(99, 102, 241, 0.2));
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }
        
        .role-badge.role-creator {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.2), rgba(236, 72, 153, 0.15));
            color: #f472b6;
            border: 0.5px solid rgba(236, 72, 153, 0.3);
            box-shadow: 0 2px 8px rgba(236, 72, 153, 0.2);
        }
        
        .role-badge.role-creator:hover {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.3), rgba(236, 72, 153, 0.2));
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
        }
        
        .role-badge.role-user {
            background: linear-gradient(135deg, rgba(129, 140, 248, 0.2), rgba(129, 140, 248, 0.15));
            color: #a5b4fc;
            border: 0.5px solid rgba(129, 140, 248, 0.3);
            box-shadow: 0 2px 8px rgba(129, 140, 248, 0.2);
        }
        
        .role-badge.role-user:hover {
            background: linear-gradient(135deg, rgba(129, 140, 248, 0.3), rgba(129, 140, 248, 0.2));
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(129, 140, 248, 0.4);
        }
        
        /* Action Buttons Enhanced */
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
            position: relative;
            overflow: hidden;
        }
        
        .btn-icon i {
            position: relative;
            z-index: 1;
            transition: all 0.25s ease;
            color: inherit;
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
        
        /* Empty State Enhanced */
        .data-table tbody tr td[colspan] {
            text-align: center;
            padding: 60px 20px;
        }
        
        .data-table tbody tr td[colspan] i {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.4;
            display: block;
        }
        
        .data-table tbody tr td[colspan] p {
            font-size: 1rem;
            color: var(--text-secondary);
            font-weight: 500;
        }
        
        /* Button Create Enhanced */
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
            position: relative;
            overflow: hidden;
        }
        
        .btn-create-event::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-create-event:hover::before {
            left: 100%;
        }
        
        .btn-create-event:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 24px rgba(99, 102, 241, 0.5) !important;
        }
        
        /* Responsive */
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
                min-width: 800px;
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
            document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"]').forEach(el => {
                el.addEventListener('mouseenter', () => { cursor.classList.add('hover'); cursorDot.classList.add('hover'); });
                el.addEventListener('mouseleave', () => { cursor.classList.remove('hover'); cursorDot.classList.remove('hover'); });
            });
        }
        
        // Create User Modal
        function openCreateUserModal() {
            document.getElementById('createUserModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeCreateUserModal() {
            document.getElementById('createUserModal').classList.remove('active');
            document.body.style.overflow = '';
            document.getElementById('createUserForm').reset();
        }
        
        document.getElementById('createUserForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            try {
                const response = await fetch('{{ route("admin.users.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Erreur lors de la création');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Erreur lors de la création');
            }
        });
        
        // Edit User Modal
        function openEditUserModal(id, name, email, role) {
            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_user_name').value = name;
            document.getElementById('edit_user_email').value = email;
            document.getElementById('edit_user_role').value = role;
            document.getElementById('editUserModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeEditUserModal() {
            document.getElementById('editUserModal').classList.remove('active');
            document.body.style.overflow = '';
            document.getElementById('editUserForm').reset();
        }
        
        document.getElementById('editUserForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const userId = document.getElementById('edit_user_id').value;
            const formData = new FormData(this);
            
            try {
                const response = await fetch(`/admin/users/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-HTTP-Method-Override': 'PUT'
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Erreur lors de la modification');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Erreur lors de la modification');
            }
        });
        
        // Delete User
        async function deleteUser(id) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
                return;
            }
            
            try {
                const response = await fetch(`/admin/users/${id}`, {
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
        
        // Close modals on background click
        document.querySelectorAll('.modal-overlay').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });
        
        // Close modals on ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay').forEach(modal => {
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                });
            }
        });
    </script>
</body>
</html>
