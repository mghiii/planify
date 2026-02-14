<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route temporaire pour créer le compte admin (à supprimer après utilisation)
Route::get('/setup-admin', function () {
    try {
        $adminExists = User::where('email', 'admin@planify.com')->exists();
        
        if ($adminExists) {
            $user = User::where('email', 'admin@planify.com')->first();
            $user->update([
                'password' => Hash::make('admin123'),
                'role' => 'admin'
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Compte admin mis à jour avec succès!',
                'email' => 'admin@planify.com',
                'password' => 'admin123'
            ]);
        } else {
            User::create([
                'name' => 'Administrateur',
                'email' => 'admin@planify.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Compte admin créé avec succès!',
                'email' => 'admin@planify.com',
                'password' => 'admin123'
            ]);
        }
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
})->name('setup.admin');

Route::get('/', function () {
    return view('landingPage');
});

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Route de déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Routes protégées par rôle
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        $events = \App\Models\Event::where('status', 'published')
            ->latest()
            ->paginate(12);
        
        $upcomingCount = \App\Models\Event::where('status', 'published')
            ->where('start_date', '>', now())
            ->count();
        
        $ticketsCount = Auth::user()->reservations()->where('status', '!=', 'cancelled')->count();
        
        return view('dashboard.user', compact('events', 'upcomingCount', 'ticketsCount'));
    })->name('user.dashboard');
    
    Route::get('/user/tickets', [ReservationController::class, 'index'])->name('user.tickets');
    
    Route::get('/user/profile', function () {
        return view('dashboard.user-profile');
    })->name('user.profile');
    
    Route::put('/user/profile', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('user.profile')->with('success', 'Profil mis à jour avec succès');
    })->name('user.profile.update');
    
    Route::put('/user/profile/password', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!\Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect']);
        }

        auth()->user()->update([
            'password' => \Hash::make($request->password),
        ]);

        return redirect()->route('user.profile')->with('success', 'Mot de passe modifié avec succès');
    })->name('user.profile.password');
    
    // Routes pour les réservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/events/{event}/reserve', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/events/{event}/reserve', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
});

Route::middleware(['auth', 'role:creator'])->group(function () {
    Route::get('/creator/dashboard', [DashboardController::class, 'creatorDashboard'])->name('creator.dashboard');
    
    // Routes pour la gestion des événements (créateurs et admins)
    Route::resource('events', EventController::class);
    
    // Routes pour les autres sections du dashboard créateur
    Route::get('/creator/tickets', [DashboardController::class, 'creatorTickets'])->name('creator.tickets');
    
    Route::get('/creator/participants', [DashboardController::class, 'creatorParticipants'])->name('creator.participants');
    Route::get('/creator/events/{eventId}/participants', [DashboardController::class, 'getEventParticipants'])->name('creator.events.participants');
    
    Route::get('/creator/analytics', [DashboardController::class, 'creatorAnalytics'])->name('creator.analytics');
    
    Route::get('/creator/profile', function () {
        return view('dashboard.creator-profile');
    })->name('creator.profile');
    
    // Routes pour les notifications
    Route::get('/creator/notifications', [NotificationController::class, 'index'])->name('creator.notifications');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/recent', [NotificationController::class, 'getRecent'])->name('notifications.recent');
    
    Route::put('/creator/profile', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('creator.profile')->with('success', 'Profil mis à jour avec succès');
    })->name('creator.profile.update');
    
    Route::put('/creator/profile/password', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!\Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect']);
        }

        auth()->user()->update([
            'password' => \Hash::make($request->password),
        ]);

        return redirect()->route('creator.profile')->with('success', 'Mot de passe modifié avec succès');
    })->name('creator.profile.password');
    
});

// Route pour voir la liste des événements (accessible à tous)
Route::get('/events', [EventController::class, 'index'])->name('events.index');

// Routes pour voir les événements (accessibles à tous)
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/admin/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    Route::get('/admin/events', [AdminController::class, 'events'])->name('admin.events');
    Route::put('/admin/events/{id}/status', [AdminController::class, 'updateEventStatus'])->name('admin.events.status');
    Route::delete('/admin/events/{id}', [AdminController::class, 'deleteEvent'])->name('admin.events.delete');
    
    Route::get('/admin/reservations', [AdminController::class, 'reservations'])->name('admin.reservations');
    Route::put('/admin/reservations/{id}/status', [AdminController::class, 'updateReservationStatus'])->name('admin.reservations.status');
    Route::delete('/admin/reservations/{id}', [AdminController::class, 'deleteReservation'])->name('admin.reservations.delete');
});
