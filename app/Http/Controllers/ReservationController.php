<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    /**
     * Show the reservation form for an event.
     */
    public function create($eventId)
    {
        $event = Event::where('status', 'published')->findOrFail($eventId);
        
        // Check if event has available spots
        if (!$event->hasAvailableSpots()) {
            return redirect()->route('events.index')
                ->with('error', 'Désolé, cet événement est complet.');
        }

        return view('reservations.create', compact('event'));
    }

    /**
     * Store a new reservation.
     */
    public function store(Request $request, $eventId)
    {
        $event = Event::where('status', 'published')->findOrFail($eventId);

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:cash,card,online',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if event has available spots
        if (!$event->hasAvailableSpots()) {
            return back()->withErrors(['quantity' => 'Désolé, cet événement est complet.'])->withInput();
        }

        // Check if requested quantity is available
        $availableSpots = $event->available_spots;
        if ($availableSpots !== null && $validated['quantity'] > $availableSpots) {
            return back()->withErrors(['quantity' => "Il ne reste que {$availableSpots} place(s) disponible(s)."])->withInput();
        }

        // Calculate total price = prix du ticket × quantité achetée
        $totalPrice = ($event->price ?? 0) * $validated['quantity'];

        try {
            DB::beginTransaction();

            $reservation = Reservation::create([
                'user_id' => Auth::id(),
                'event_id' => $event->id,
                'quantity' => $validated['quantity'],
                'total_price' => $totalPrice,
                'status' => 'confirmed', // Auto-confirm for now
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('reservations.show', $reservation->id)
                ->with('success', 'Réservation confirmée avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la réservation.'])->withInput();
        }
    }

    /**
     * Display the specified reservation.
     */
    public function show($id)
    {
        $reservation = Reservation::where('user_id', Auth::id())->findOrFail($id);
        
        return view('reservations.show', compact('reservation'));
    }

    /**
     * Display user's reservations.
     */
    public function index()
    {
        $reservations = Auth::user()->reservations()
            ->with('event')
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    /**
     * Cancel a reservation.
     */
    public function cancel($id)
    {
        $reservation = Reservation::where('user_id', Auth::id())->findOrFail($id);

        if ($reservation->isCancelled()) {
            return back()->with('error', 'Cette réservation est déjà annulée.');
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Réservation annulée avec succès.');
    }

    /**
     * Delete a reservation permanently.
     */
    public function destroy($id)
    {
        $reservation = Reservation::where('user_id', Auth::id())->findOrFail($id);

        $reservation->delete();

        return back()->with('success', 'Réservation supprimée avec succès.');
    }
}
