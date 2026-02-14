<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'événement - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/event-form.css') }}">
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
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="form-container">
            <div class="form-header">
                <h2>Modifier l'événement</h2>
                <p>{{ $event->title }}</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" class="event-form">
                @csrf
                @method('PUT')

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

                <div class="form-row">
                    <div class="form-group">
                        <label for="title">
                            <i class="fas fa-heading"></i>
                            Titre de l'événement *
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            value="{{ old('title', $event->title) }}"
                            class="form-input @error('title') error @enderror" 
                            required
                            autofocus
                        >
                        @error('title')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="description">
                            <i class="fas fa-align-left"></i>
                            Description *
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-textarea @error('description') error @enderror" 
                            rows="6"
                            required
                        >{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="start_date">
                            <i class="fas fa-calendar-alt"></i>
                            Date de début *
                        </label>
                        <input 
                            type="datetime-local" 
                            id="start_date" 
                            name="start_date" 
                            value="{{ old('start_date', $event->start_date->format('Y-m-d\TH:i')) }}"
                            class="form-input @error('start_date') error @enderror" 
                            required
                        >
                        @error('start_date')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date">
                            <i class="fas fa-calendar-check"></i>
                            Date de fin *
                        </label>
                        <input 
                            type="datetime-local" 
                            id="end_date" 
                            name="end_date" 
                            value="{{ old('end_date', $event->end_date->format('Y-m-d\TH:i')) }}"
                            class="form-input @error('end_date') error @enderror" 
                            required
                        >
                        @error('end_date')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="location">
                            <i class="fas fa-map-marker-alt"></i>
                            Lieu *
                        </label>
                        <input 
                            type="text" 
                            id="location" 
                            name="location" 
                            value="{{ old('location', $event->location) }}"
                            class="form-input @error('location') error @enderror" 
                            required
                        >
                        @error('location')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                    <label for="price">
                        <i class="fas fa-coins"></i>
                        Prix (DH)
                    </label>
                        <input 
                            type="number" 
                            id="price" 
                            name="price" 
                            value="{{ old('price', $event->price) }}"
                            class="form-input @error('price') error @enderror" 
                            step="0.01"
                            min="0"
                        >
                        @error('price')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="max_participants">
                            <i class="fas fa-users"></i>
                            Nombre maximum de participants
                        </label>
                        <input 
                            type="number" 
                            id="max_participants" 
                            name="max_participants" 
                            value="{{ old('max_participants', $event->max_participants) }}"
                            class="form-input @error('max_participants') error @enderror" 
                            min="1"
                        >
                        @error('max_participants')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="image">
                            <i class="fas fa-image"></i>
                            Image de l'événement
                        </label>
                        <div class="file-upload-wrapper">
                            @if($event->image)
                                <div class="current-image">
                                    <img src="{{ asset('storage/' . $event->image) }}" alt="Image actuelle">
                                    <span>Image actuelle</span>
                                </div>
                            @endif
                            <input 
                                type="file" 
                                id="image" 
                                name="image" 
                                accept="image/*"
                                class="file-input @error('image') error @enderror"
                                onchange="previewImage(this)"
                            >
                            <label for="image" class="file-label">
                                <i class="fas fa-upload"></i>
                                <span>{{ $event->image ? 'Changer l\'image' : 'Choisir une image' }}</span>
                            </label>
                            <div id="image-preview" class="image-preview"></div>
                        </div>
                        @error('image')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="status">
                            <i class="fas fa-toggle-on"></i>
                            Statut *
                        </label>
                        <div class="status-selector">
                            <label class="status-option">
                                <input type="radio" name="status" value="draft" {{ old('status', $event->status) === 'draft' ? 'checked' : '' }} required>
                                <div class="status-card">
                                    <i class="fas fa-edit"></i>
                                    <span>Brouillon</span>
                                </div>
                            </label>
                            <label class="status-option">
                                <input type="radio" name="status" value="published" {{ old('status', $event->status) === 'published' ? 'checked' : '' }}>
                                <div class="status-card">
                                    <i class="fas fa-globe"></i>
                                    <span>Publié</span>
                                </div>
                            </label>
                            <label class="status-option">
                                <input type="radio" name="status" value="cancelled" {{ old('status', $event->status) === 'cancelled' ? 'checked' : '' }}>
                                <div class="status-card">
                                    <i class="fas fa-times-circle"></i>
                                    <span>Annulé</span>
                                </div>
                            </label>
                        </div>
                        @error('status')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('creator.dashboard') }}" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>

            <div class="delete-section">
                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ? Cette action est irréversible.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">
                        <i class="fas fa-trash"></i>
                        Supprimer l'événement
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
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

        document.querySelectorAll('.status-option input').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-card').forEach(card => {
                    card.classList.remove('selected');
                });
                if (this.checked) {
                    this.closest('.status-option').querySelector('.status-card').classList.add('selected');
                }
            });
        });
    </script>
</body>
</html>
