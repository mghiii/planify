<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display admin dashboard with statistics.
     */
    public function dashboard()
    {
        // Statistics
        $totalUsers = User::count();
        $totalCreators = User::where('role', 'creator')->count();
        $totalRegularUsers = User::where('role', 'user')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        
        $totalEvents = Event::count();
        $publishedEvents = Event::where('status', 'published')->count();
        $draftEvents = Event::where('status', 'draft')->count();
        $cancelledEvents = Event::where('status', 'cancelled')->count();
        
        $totalReservations = Reservation::count();
        $confirmedReservations = Reservation::where('status', 'confirmed')->count();
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $cancelledReservations = Reservation::where('status', 'cancelled')->count();
        
        $totalRevenue = Reservation::where('status', '!=', 'cancelled')->sum('total_price');
        $revenueThisMonth = Reservation::where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');
        
        // Recent activity
        $recentEvents = Event::latest()->take(5)->with('creator')->get();
        $recentUsers = User::latest()->take(5)->get();
        $recentReservations = Reservation::latest()->take(5)->with(['user', 'event'])->get();
        
        // Events by month (last 6 months)
        $eventsByMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $eventsByMonth[] = [
                'month' => $month->format('M'),
                'count' => Event::whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->count()
            ];
        }
        
        // Revenue by month (last 6 months)
        $revenueByMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenueByMonth[] = [
                'month' => $month->format('M'),
                'revenue' => (float) Reservation::where('status', '!=', 'cancelled')
                    ->whereMonth('created_at', $month->month)
                    ->whereYear('created_at', $month->year)
                    ->sum('total_price')
            ];
        }
        
        return view('dashboard.admin', compact(
            'totalUsers',
            'totalCreators',
            'totalRegularUsers',
            'totalAdmins',
            'totalEvents',
            'publishedEvents',
            'draftEvents',
            'cancelledEvents',
            'totalReservations',
            'confirmedReservations',
            'pendingReservations',
            'cancelledReservations',
            'totalRevenue',
            'revenueThisMonth',
            'recentEvents',
            'recentUsers',
            'recentReservations',
            'eventsByMonth',
            'revenueByMonth'
        ));
    }
    
    /**
     * Display all users with pagination and filters.
     */
    public function users(Request $request)
    {
        $query = User::query();
        
        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filter by role
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }
        
        $users = $query->latest()->paginate(15);
        
        return view('dashboard.admin-users', compact('users'));
    }
    
    /**
     * Store a new user (via popup).
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,creator,user',
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Utilisateur créé avec succès',
            'user' => $user
        ]);
    }
    
    /**
     * Update a user (via popup).
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,creator,user',
        ]);
        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Utilisateur mis à jour avec succès',
            'user' => $user
        ]);
    }
    
    /**
     * Delete a user.
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez pas supprimer votre propre compte'
            ], 403);
        }
        
        $user->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Utilisateur supprimé avec succès'
        ]);
    }
    
    /**
     * Display all events with pagination and filters.
     */
    public function events(Request $request)
    {
        $query = Event::with('creator');
        
        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $events = $query->latest()->paginate(15);
        
        return view('dashboard.admin-events', compact('events'));
    }
    
    /**
     * Update event status.
     */
    public function updateEventStatus(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:published,draft,cancelled',
        ]);
        
        $event->update(['status' => $request->status]);
        
        return response()->json([
            'success' => true,
            'message' => 'Statut de l\'événement mis à jour',
            'event' => $event
        ]);
    }
    
    /**
     * Delete an event.
     */
    public function deleteEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Événement supprimé avec succès'
        ]);
    }
    
    /**
     * Display all reservations with pagination and filters.
     */
    public function reservations(Request $request)
    {
        $query = Reservation::with(['user', 'event']);
        
        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('event', function($eventQuery) use ($search) {
                    $eventQuery->where('title', 'like', "%{$search}%");
                });
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $reservations = $query->latest()->paginate(15);
        
        return view('dashboard.admin-reservations', compact('reservations'));
    }
    
    /**
     * Update reservation status.
     */
    public function updateReservationStatus(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:confirmed,pending,cancelled',
        ]);
        
        $reservation->update(['status' => $request->status]);
        
        return response()->json([
            'success' => true,
            'message' => 'Statut de la réservation mis à jour',
            'reservation' => $reservation
        ]);
    }
    
    /**
     * Delete a reservation.
     */
    public function deleteReservation($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Réservation supprimée avec succès'
        ]);
    }
}
