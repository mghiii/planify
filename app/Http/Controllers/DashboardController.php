<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get creator dashboard statistics.
     */
    public function creatorDashboard()
    {
        $user = Auth::user();
        
        // Get user's events
        $userEvents = $user->events();
        
        // Total events created
        $totalEvents = $userEvents->count();
        
        // Events created this month
        $eventsThisMonth = $userEvents->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // Get all reservations for user's events
        $eventIds = $userEvents->pluck('id');
        $reservations = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled');
        
        // Total participants (unique users who reserved)
        $totalParticipants = $reservations->distinct('user_id')->count('user_id');
        
        // Participants this week
        $participantsThisWeek = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->distinct('user_id')
            ->count('user_id');
        
        // Total tickets sold (somme de toutes les quantités de billets)
        $totalTicketsSold = $reservations->sum('quantity');
        
        // Tickets sold today
        $ticketsSoldToday = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereDate('created_at', today())
            ->sum('quantity');
        
        // Total revenue (somme de tous les total_price)
        // total_price = prix_du_ticket × quantité_achetée pour chaque réservation
        // Le revenu total = somme de tous les total_price des réservations non annulées
        $totalRevenue = $reservations->sum('total_price');
        
        // Revenue this month
        $revenueThisMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');
        
        // Revenue last month for percentage calculation
        $revenueLastMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total_price');
        
        // Calculate revenue percentage change
        $revenuePercentageChange = 0;
        if ($revenueLastMonth > 0) {
            $revenuePercentageChange = round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1);
        } elseif ($revenueThisMonth > 0) {
            $revenuePercentageChange = 100;
        }
        
        // Active events (published)
        $activeEvents = $userEvents->where('status', 'published')->count();
        
        // Recent events for display
        $recentEvents = $userEvents->latest()->take(6)->get();
        
        // Sales by month (last 6 months)
        $salesByMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthSales = Reservation::whereIn('event_id', $eventIds)
                ->where('status', '!=', 'cancelled')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('quantity');
            
            $salesByMonth[] = [
                'month' => $month->format('M'),
                'sales' => (float) $monthSales
            ];
        }
        
        // Events by status
        $eventsByStatus = [
            'published' => $userEvents->where('status', 'published')->count(),
            'draft' => $userEvents->where('status', 'draft')->count(),
            'cancelled' => $userEvents->where('status', 'cancelled')->count(),
        ];
        
        return view('dashboard.creator', compact(
            'totalEvents',
            'eventsThisMonth',
            'totalParticipants',
            'participantsThisWeek',
            'totalTicketsSold',
            'ticketsSoldToday',
            'totalRevenue',
            'revenueThisMonth',
            'revenuePercentageChange',
            'activeEvents',
            'recentEvents',
            'salesByMonth',
            'eventsByStatus'
        ));
    }
    
    /**
     * Get creator tickets page data.
     */
    public function creatorTickets(Request $request)
    {
        $user = Auth::user();
        
        // Get user's events IDs
        $eventIds = $user->events()->pluck('id');
        
        // Get all reservations for user's events
        $reservationsQuery = Reservation::whereIn('event_id', $eventIds)
            ->with(['event', 'user'])
            ->latest();
        
        // Apply filters
        if ($request->has('event_id') && $request->event_id) {
            $reservationsQuery->where('event_id', $request->event_id);
        }
        
        if ($request->has('status') && $request->status) {
            $reservationsQuery->where('status', $request->status);
        }
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $reservationsQuery->where(function($query) use ($search) {
                $query->whereHas('event', function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }
        
        $reservations = $reservationsQuery->paginate(15);
        
        // Statistics
        // Total tickets sold = somme de toutes les quantités
        $totalTicketsSold = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->sum('quantity');
        
        // Total revenue = somme de tous les total_price
        // Chaque total_price = prix_du_ticket × quantité_achetée
        $totalRevenue = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');
        
        $ticketsThisMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('quantity');
        
        $revenueThisMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');
        
        $revenueLastMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total_price');
        
        $revenuePercentageChange = 0;
        if ($revenueLastMonth > 0) {
            $revenuePercentageChange = round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1);
        } elseif ($revenueThisMonth > 0) {
            $revenuePercentageChange = 100;
        }
        
        $activeEvents = $user->events()->where('status', 'published')->count();
        
        $uniqueParticipants = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->distinct('user_id')
            ->count('user_id');
        
        $participantsThisWeek = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->distinct('user_id')
            ->count('user_id');
        
        // Get user's published events for filter dropdown
        $userEvents = $user->events()->where('status', 'published')->get();
        
        return view('dashboard.creator-tickets', compact(
            'reservations',
            'totalTicketsSold',
            'totalRevenue',
            'ticketsThisMonth',
            'revenueThisMonth',
            'revenuePercentageChange',
            'activeEvents',
            'uniqueParticipants',
            'participantsThisWeek',
            'userEvents'
        ));
    }
    
    /**
     * Get creator participants page data.
     */
    public function creatorParticipants(Request $request)
    {
        $user = Auth::user();
        
        // Get user's events IDs
        $eventIds = $user->events()->pluck('id');
        
        // Get all reservations for user's events (non-cancelled)
        $reservationsQuery = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled');
        
        // Total participants (total quantity of tickets sold)
        $totalParticipants = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->sum('quantity');
        
        // Participants this month
        $participantsThisMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('quantity');
        
        // Participants last month for percentage calculation
        $participantsLastMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('quantity');
        
        // Calculate participants percentage change
        $participantsPercentageChange = 0;
        if ($participantsLastMonth > 0) {
            $participantsPercentageChange = round((($participantsThisMonth - $participantsLastMonth) / $participantsLastMonth) * 100, 1);
        } elseif ($participantsThisMonth > 0) {
            $participantsPercentageChange = 100;
        }
        
        // Published events count
        $publishedEventsCount = $user->events()->where('status', 'published')->count();
        
        // Published events last month for comparison
        $publishedEventsLastMonth = $user->events()
            ->where('status', 'published')
            ->whereMonth('created_at', '<', now()->month)
            ->orWhere(function($query) {
                $query->where('status', 'published')
                    ->whereMonth('created_at', now()->subMonth()->month)
                    ->whereYear('created_at', now()->subMonth()->year);
            })
            ->count();
        
        // Unique participants (distinct users)
        $uniqueParticipants = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->distinct('user_id')
            ->count('user_id');
        
        // Unique participants this week
        $uniqueParticipantsThisWeek = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->distinct('user_id')
            ->count('user_id');
        
        // Unique participants last week for comparison
        $uniqueParticipantsLastWeek = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])
            ->distinct('user_id')
            ->count('user_id');
        
        // Calculate unique participants percentage change
        $uniqueParticipantsPercentageChange = 0;
        if ($uniqueParticipantsLastWeek > 0) {
            $uniqueParticipantsPercentageChange = round((($uniqueParticipantsThisWeek - $uniqueParticipantsLastWeek) / $uniqueParticipantsLastWeek) * 100, 1);
        } elseif ($uniqueParticipantsThisWeek > 0) {
            $uniqueParticipantsPercentageChange = 100;
        }
        
        // Participation rate calculation
        // Calculate average participation rate per event (for events with capacity defined)
        $publishedEventsCollection = $user->events()->where('status', 'published')->get();
        $participationRate = 0;
        
        $eventsWithCapacity = $publishedEventsCollection->filter(function($event) {
            return $event->max_participants !== null && $event->max_participants > 0;
        });
        
        if ($eventsWithCapacity->count() > 0) {
            // Calculate participation rate for each event and get the average
            $totalRate = 0;
            $count = 0;
            
            foreach ($eventsWithCapacity as $event) {
                $eventParticipants = Reservation::where('event_id', $event->id)
                    ->where('status', '!=', 'cancelled')
                    ->sum('quantity');
                
                if ($event->max_participants > 0) {
                    $eventRate = ($eventParticipants / $event->max_participants) * 100;
                    $totalRate += $eventRate;
                    $count++;
                }
            }
            
            if ($count > 0) {
                $participationRate = round($totalRate / $count, 1);
            }
        } else {
            // If no events have capacity defined but there are participants, 
            // show a meaningful metric: percentage of events with at least one participant
            if ($publishedEventsCollection->count() > 0) {
                $eventsWithParticipants = 0;
                foreach ($publishedEventsCollection as $event) {
                    $eventParticipants = Reservation::where('event_id', $event->id)
                        ->where('status', '!=', 'cancelled')
                        ->sum('quantity');
                    if ($eventParticipants > 0) {
                        $eventsWithParticipants++;
                    }
                }
                $participationRate = round(($eventsWithParticipants / $publishedEventsCollection->count()) * 100, 1);
            }
        }
        
        // Get events with participant counts
        $eventsQuery = $user->events()->where('status', 'published');
        
        // Apply search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $eventsQuery->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }
        
        // Apply event filter
        if ($request->has('event_id') && $request->event_id) {
            $eventsQuery->where('id', $request->event_id);
        }
        
        $events = $eventsQuery->latest()->get();
        
        // Add participant count and capacity info to each event
        $events->each(function($event) {
            $event->participant_count = Reservation::where('event_id', $event->id)
                ->where('status', '!=', 'cancelled')
                ->sum('quantity');
            
            $event->capacity_percentage = 0;
            if ($event->max_participants > 0) {
                $event->capacity_percentage = round(($event->participant_count / $event->max_participants) * 100, 1);
            }
        });
        
        // Get user's published events for filter dropdown
        $userEvents = $user->events()->where('status', 'published')->get();
        
        return view('dashboard.creator-participants', compact(
            'totalParticipants',
            'participantsThisMonth',
            'participantsPercentageChange',
            'publishedEventsCount',
            'uniqueParticipants',
            'uniqueParticipantsThisWeek',
            'uniqueParticipantsPercentageChange',
            'participationRate',
            'events',
            'userEvents'
        ));
    }
    
    /**
     * Get participants for a specific event (AJAX).
     */
    public function getEventParticipants($eventId)
    {
        $user = Auth::user();
        
        // Verify that the event belongs to the user
        $event = $user->events()->findOrFail($eventId);
        
        // Get all reservations for this event
        $reservations = Reservation::where('event_id', $eventId)
            ->where('status', '!=', 'cancelled')
            ->with('user')
            ->latest()
            ->get();
        
        $participants = $reservations->map(function($reservation) {
            return [
                'id' => $reservation->id,
                'user_name' => $reservation->user->name,
                'user_email' => $reservation->user->email,
                'quantity' => $reservation->quantity,
                'total_price' => number_format($reservation->total_price, 2),
                'status' => $reservation->status,
                'created_at' => $reservation->created_at->format('d/m/Y à H:i'),
                'payment_method' => $reservation->payment_method ?? 'N/A',
            ];
        });
        
        return response()->json([
            'success' => true,
            'participants' => $participants,
            'total' => $participants->count()
        ]);
    }
    
    /**
     * Get creator analytics page data.
     */
    public function creatorAnalytics(Request $request)
    {
        $user = Auth::user();
        
        // Get user's events IDs
        $eventIds = $user->events()->pluck('id');
        
        // Key Metrics
        // Events created
        $totalEvents = $user->events()->count();
        $eventsThisMonth = $user->events()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // Total views (placeholder - would need a views table)
        $totalViews = 0; // TODO: Implement views tracking
        $viewsThisWeek = 0; // TODO: Implement views tracking
        
        // Total participants
        $totalParticipants = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->sum('quantity');
        
        $participantsThisMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('quantity');
        
        $participantsLastMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('quantity');
        
        $participantsPercentageChange = 0;
        if ($participantsLastMonth > 0) {
            $participantsPercentageChange = round((($participantsThisMonth - $participantsLastMonth) / $participantsLastMonth) * 100, 1);
        } elseif ($participantsThisMonth > 0) {
            $participantsPercentageChange = 100;
        }
        
        // Total revenue
        $totalRevenue = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');
        
        $revenueThisMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');
        
        $revenueLastMonth = Reservation::whereIn('event_id', $eventIds)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total_price');
        
        $revenuePercentageChange = 0;
        if ($revenueLastMonth > 0) {
            $revenuePercentageChange = round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1);
        } elseif ($revenueThisMonth > 0) {
            $revenuePercentageChange = 100;
        }
        
        // Events evolution (last 6 months)
        $eventsEvolution = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthEvents = $user->events()
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            
            $eventsEvolution[] = [
                'month' => $month->format('M'),
                'count' => $monthEvents
            ];
        }
        
        // Events by status
        $eventsByStatus = [
            'published' => $user->events()->where('status', 'published')->count(),
            'draft' => $user->events()->where('status', 'draft')->count(),
            'cancelled' => $user->events()->where('status', 'cancelled')->count(),
        ];
        
        // Revenue by month (last 6 months)
        $revenueByMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthRevenue = Reservation::whereIn('event_id', $eventIds)
                ->where('status', '!=', 'cancelled')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total_price');
            
            $revenueByMonth[] = [
                'month' => $month->format('M'),
                'revenue' => (float) $monthRevenue
            ];
        }
        
        // Top events by participants
        $topEvents = $user->events()
            ->where('status', 'published')
            ->get()
            ->map(function($event) {
                $event->participant_count = Reservation::where('event_id', $event->id)
                    ->where('status', '!=', 'cancelled')
                    ->sum('quantity');
                
                $event->revenue = Reservation::where('event_id', $event->id)
                    ->where('status', '!=', 'cancelled')
                    ->sum('total_price');
                
                $event->capacity_percentage = 0;
                if ($event->max_participants > 0) {
                    $event->capacity_percentage = round(($event->participant_count / $event->max_participants) * 100, 1);
                }
                
                return $event;
            })
            ->sortByDesc('participant_count')
            ->take(5)
            ->values();
        
        // Top events for chart (top 3)
        $topEventsForChart = $topEvents->take(3)->map(function($event) {
            return [
                'title' => $event->title,
                'participants' => $event->participant_count
            ];
        });
        
        // Performance metrics
        // Conversion rate (reservations / total views) - placeholder
        $conversionRate = 0; // TODO: Implement with views tracking
        
        // Average booking time (time between event creation and first reservation)
        $avgBookingTime = null;
        $eventsWithReservations = $user->events()
            ->whereHas('reservations', function($query) {
                $query->where('status', '!=', 'cancelled');
            })
            ->get();
        
        if ($eventsWithReservations->count() > 0) {
            $totalBookingTime = 0;
            $count = 0;
            foreach ($eventsWithReservations as $event) {
                $firstReservation = Reservation::where('event_id', $event->id)
                    ->where('status', '!=', 'cancelled')
                    ->orderBy('created_at', 'asc')
                    ->first();
                
                if ($firstReservation) {
                    $bookingTime = $event->created_at->diffInHours($firstReservation->created_at);
                    $totalBookingTime += $bookingTime;
                    $count++;
                }
            }
            if ($count > 0) {
                $avgBookingTime = round($totalBookingTime / $count, 1);
            }
        }
        
        // Average fill rate
        $avgFillRate = 0;
        $eventsWithCapacity = $user->events()
            ->where('status', 'published')
            ->whereNotNull('max_participants')
            ->where('max_participants', '>', 0)
            ->get();
        
        if ($eventsWithCapacity->count() > 0) {
            $totalFillRate = 0;
            foreach ($eventsWithCapacity as $event) {
                $participants = Reservation::where('event_id', $event->id)
                    ->where('status', '!=', 'cancelled')
                    ->sum('quantity');
                $fillRate = ($participants / $event->max_participants) * 100;
                $totalFillRate += $fillRate;
            }
            $avgFillRate = round($totalFillRate / $eventsWithCapacity->count(), 1);
        }
        
        // Average rating (placeholder)
        $avgRating = null; // TODO: Implement rating system
        
        return view('dashboard.creator-analytics', compact(
            'totalEvents',
            'eventsThisMonth',
            'totalViews',
            'viewsThisWeek',
            'totalParticipants',
            'participantsThisMonth',
            'participantsPercentageChange',
            'totalRevenue',
            'revenueThisMonth',
            'revenuePercentageChange',
            'eventsEvolution',
            'eventsByStatus',
            'revenueByMonth',
            'topEvents',
            'topEventsForChart',
            'conversionRate',
            'avgBookingTime',
            'avgFillRate',
            'avgRating'
        ));
    }
}
