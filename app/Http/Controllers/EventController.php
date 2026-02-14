<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
        $this->middleware('role:creator,admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Auth::check()) {
            $events = Event::where('status', 'published')->latest()->paginate(12);
            return view('events.index', compact('events'));
        }

        if (Auth::user()->isCreator() || Auth::user()->isAdmin()) {
            $events = Auth::user()->isAdmin() 
                ? Event::latest()->paginate(12)
                : Auth::user()->events()->latest()->paginate(12);
        } else {
            $events = Event::where('status', 'published')->latest()->paginate(12);
        }
        
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'location' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $validated['creator_id'] = Auth::id();

        $event = Event::create($validated);

        // Créer une notification si l'événement est publié
        if ($validated['status'] === 'published') {
            NotificationHelper::notifyEventPublished(Auth::id(), $event->title);
        }

        return redirect()->route('creator.dashboard')
            ->with('success', 'Événement créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        // Vérifier que l'utilisateur est le créateur ou un admin
        if ($event->creator_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        // Vérifier que l'utilisateur est le créateur ou un admin
        if ($event->creator_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'location' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published,cancelled',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $oldStatus = $event->status;
        $event->update($validated);

        // Créer des notifications selon les changements
        if ($oldStatus !== 'published' && $validated['status'] === 'published') {
            NotificationHelper::notifyEventPublished(Auth::id(), $event->title);
        } elseif ($validated['status'] === 'cancelled') {
            NotificationHelper::notifyEventCancelled(Auth::id(), $event->title);
        }

        return redirect()->route('creator.dashboard')
            ->with('success', 'Événement mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        // Vérifier que l'utilisateur est le créateur ou un admin
        if ($event->creator_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Vous n\'êtes pas autorisé à supprimer cet événement.');
        }

        // Supprimer l'image si elle existe
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('creator.dashboard')
            ->with('success', 'Événement supprimé avec succès !');
    }
}
