<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@auth @if(Auth::user()->isCreator() || Auth::user()->isAdmin()) Mes événements @else Événements disponibles @endif @else Événements disponibles @endauth - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Curseur personnalisé -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <div class="dashboard-layout">
        @auth
            @if(Auth::user()->isCreator() || Auth::user()->isAdmin())
                @include('dashboard.partials.sidebar')
            @else
                @include('dashboard.partials.sidebar-user')
            @endif
        @else
            <!-- Sidebar pour visiteurs -->
            <aside class="sidebar">
                <div class="sidebar-header">
                    <h1 class="sidebar-logo">PLANIFY</h1>
                </div>
                <nav class="sidebar-nav">
                    <a href="{{ route('events.index') }}" class="nav-item active">
                        <i class="fas fa-calendar"></i>
                        <span>Événements</span>
                    </a>
                    <a href="{{ route('login') }}" class="nav-item">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Connexion</span>
                    </a>
                    <a href="{{ route('register') }}" class="nav-item">
                        <i class="fas fa-user-plus"></i>
                        <span>Inscription</span>
                    </a>
                </nav>
            </aside>
        @endauth

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-content">
                    <h2 class="page-title">@auth @if(Auth::user()->isCreator() || Auth::user()->isAdmin()) Mes événements @else Événements disponibles @endif @else Événements disponibles @endauth</h2>
                    <div class="top-bar-actions">
                        @auth
                            @if(Auth::user()->isCreator() || Auth::user()->isAdmin())
                                <button onclick="openEventModal()" class="btn-create-event">
                                    <i class="fas fa-plus"></i>
                                    Créer un événement
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-create-event">
                                <i class="fas fa-sign-in-alt"></i>
                                Se connecter
                            </a>
                        @endauth
                    </div>
                </div>
            </header>

            <div class="dashboard-content-wrapper">
                <div class="events-grid-full">
                    @forelse($events as $event)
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
                                <div class="event-actions">
                                    @auth
                                        @if((Auth::user()->isCreator() && $event->creator_id === Auth::id()) || Auth::user()->isAdmin())
                                            <button onclick="openEventEditModal({{ $event->id }})" class="btn-icon" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        @endif
                                    @endauth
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
                            <h3>@auth Vous n'avez pas encore créé d'événement @else Aucun événement disponible @endauth</h3>
                            <p>@auth Commencez à créer et gérer vos événements dès maintenant @else Découvrez bientôt nos événements @endauth</p>
                            @auth
                                @if(Auth::user()->isCreator() || Auth::user()->isAdmin())
                                    <button onclick="openEventModal()" class="btn-primary btn-empty-state">
                                        <i class="fas fa-plus"></i>
                                        <span>Créer mon premier événement</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('register') }}" class="btn-primary btn-empty-state">
                                    <i class="fas fa-user-plus"></i>
                                    <span>S'inscrire pour créer des événements</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            @endauth
                        </div>
                    @endforelse
                </div>

                @if($events->hasPages())
                    <div class="pagination-wrapper">
                        {{ $events->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>

    <script>
        // Event Detail Modal
        function openEventDetailModal(eventId) {
            const eventCard = document.querySelector(`[data-event-id="${eventId}"]`);
            if (eventCard) {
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

                document.getElementById('eventDetailModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeEventDetailModal() {
            document.getElementById('eventDetailModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.getElementById('eventDetailModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEventDetailModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEventDetailModal();
                closeEventEditModal();
                closeEventModal();
            }
        });

        // Event Modal (Création)
        function openEventModal() {
            document.getElementById('eventModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeEventModal() {
            document.getElementById('eventModal').classList.remove('active');
            document.body.style.overflow = '';
            document.getElementById('eventForm').reset();
            document.getElementById('modal-image-preview').innerHTML = '';
        }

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

                document.getElementById('edit_modal_title').value = eventData.title;
                document.getElementById('edit_modal_description').value = eventData.description;
                document.getElementById('edit_modal_start_date').value = eventData.start;
                document.getElementById('edit_modal_end_date').value = eventData.end;
                document.getElementById('edit_modal_location').value = eventData.location;
                document.getElementById('edit_modal_price').value = eventData.price || '';
                document.getElementById('edit_modal_max_participants').value = eventData.max || '';

                document.querySelectorAll('#editEventModal input[name="status"]').forEach(radio => {
                    if (radio.value === eventData.status) {
                        radio.checked = true;
                    }
                });
                setTimeout(() => updateStatusCards(), 10);

                const preview = document.getElementById('edit-modal-image-preview');
                if (eventData.image) {
                    preview.innerHTML = `<img src="${eventData.image}" alt="Current image"><span class="current-image-label">Image actuelle</span>`;
                } else {
                    preview.innerHTML = '';
                }

                document.getElementById('editEventForm').action = `/events/${eventData.id}`;

                document.getElementById('editEventModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeEventEditModal() {
            document.getElementById('editEventModal').classList.remove('active');
            document.body.style.overflow = '';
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

        function previewEditModalImage(input) {
            const preview = document.getElementById('edit-modal-image-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                const currentImg = preview.querySelector('img[src*="storage"]');
                if (currentImg) {
                    preview.innerHTML = currentImg.outerHTML + '<span class="current-image-label">Image actuelle</span>';
                }
            }
        }

        // Close modals on background click
        document.getElementById('eventModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEventModal();
            }
        });

        document.getElementById('editEventModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeEventEditModal();
            }
        });

        // Status cards animation
        document.querySelectorAll('#eventModal input[name="status"], #editEventModal input[name="status"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll(`#${this.closest('.modal-container').id} .modal-status-card`).forEach(card => {
                    card.classList.remove('selected');
                });
                if (this.checked) {
                    this.closest('.modal-status-option').querySelector('.modal-status-card').classList.add('selected');
                }
            });
        });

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
            document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary, .btn-create-event').forEach(el => {
                el.addEventListener('mouseenter', () => { cursor.classList.add('hover'); cursorDot.classList.add('hover'); });
                el.addEventListener('mouseleave', () => { cursor.classList.remove('hover'); cursorDot.classList.remove('hover'); });
            });
            document.addEventListener('mousedown', () => { cursor.classList.add('click'); cursorDot.classList.add('click'); });
            document.addEventListener('mouseup', () => { cursor.classList.remove('click'); cursorDot.classList.remove('click'); });
        }
    </script>
</body>
</html>

<!-- Event Creation Modal -->
@auth
    @if(Auth::user()->isCreator() || Auth::user()->isAdmin())
        <div id="eventModal" class="modal-overlay">
            <div class="modal-container">
                <div class="modal-header">
                    <h2>Créer un nouvel événement</h2>
                    <button class="modal-close" onclick="closeEventModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form id="eventForm" method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="modal-form">
                    @csrf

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
                            required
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
    @endif
@endauth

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
