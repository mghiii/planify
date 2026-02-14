# Système d'authentification - Planify

## Installation et configuration

### 1. Configuration de la base de données

Assurez-vous que votre fichier `.env` est correctement configuré :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=events
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Exécuter les migrations

```bash
php artisan migrate
```

Cela créera les tables suivantes :

- `users` (avec le champ `role` : admin, creator, user)
- `events` (liée aux utilisateurs via `creator_id`)

### 3. Routes disponibles

#### Routes publiques

- `GET /` - Page d'accueil (landing page)
- `GET /login` - Formulaire de connexion
- `POST /login` - Traitement de la connexion
- `GET /register` - Formulaire d'inscription
- `POST /register` - Traitement de l'inscription

#### Routes protégées

- `POST /logout` - Déconnexion (nécessite authentification)
- `GET /user/dashboard` - Dashboard utilisateur (rôle: user)
- `GET /creator/dashboard` - Dashboard créateur (rôle: creator)
- `GET /admin/dashboard` - Dashboard admin (rôle: admin)

### 4. Types de comptes

#### Utilisateur (user)

- Peut participer aux événements
- Accès au dashboard utilisateur

#### Créateur (creator)

- Peut créer et gérer des événements
- Accès au dashboard créateur

#### Administrateur (admin)

- Accès complet à toutes les fonctionnalités
- Accès au dashboard admin
- Note: Les admins doivent être créés manuellement dans la base de données

### 5. Créer un administrateur

Pour créer un administrateur, vous pouvez utiliser tinker :

```bash
php artisan tinker
```

Puis exécutez :

```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@planify.com';
$user->password = Hash::make('password');
$user->role = 'admin';
$user->save();
```

### 6. Modèles et relations

#### User Model

- `events()` - Relation hasMany vers Event (pour les créateurs)
- `isAdmin()` - Vérifie si l'utilisateur est admin
- `isCreator()` - Vérifie si l'utilisateur est créateur
- `isUser()` - Vérifie si l'utilisateur est un utilisateur standard

#### Event Model

- `creator()` - Relation belongsTo vers User

### 7. Middleware

Le middleware `CheckRole` est disponible pour protéger les routes :

```php
Route::middleware(['auth', 'role:admin,creator'])->group(function () {
    // Routes accessibles aux admins et créateurs
});
```

### 8. Utilisation

1. Accédez à `/register` pour créer un compte (utilisateur ou créateur)
2. Connectez-vous via `/login`
3. Vous serez redirigé vers le dashboard approprié selon votre rôle
4. Les admins doivent être créés manuellement

### 9. Prochaines étapes

- Créer les vues de dashboard pour chaque rôle
- Implémenter la gestion des événements (CRUD)
- Ajouter la fonctionnalité de participation aux événements
- Implémenter le système de billetterie
