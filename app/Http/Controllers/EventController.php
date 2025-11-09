<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    
    public function index(Request $request)
    {
        $type = $request->query('type');
        $category = $request->query('category');
        $search = $request->query('search');

        $query = Event::with('user');

        if ($type) {
            $query->where('type', $type);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('organizer', 'like', "%{$search}%");
            });
        }

        $query->orderBy('event_date', 'desc');
        $events = $query->paginate(12);

        $categories = Event::select('category')
            ->distinct()
            ->pluck('category');

        $popularEvents = Event::with('user')
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        return view('events.index', compact('events', 'categories', 'type', 'category', 'search', 'popularEvents'));
    }

  
    public function create()
    {
        return view('events.create');
    }

  
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:seminar,workshop,pelatihan',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'max_participants' => 'required|integer|min:1',
            'event_mode' => 'required|in:online,offline',
            'event_date' => 'required|date|after:now',
            'location' => 'nullable|string',
            'registration_link' => 'nullable|url',
            'organizer' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $validated['user_id'] = auth()->id() ?? 1;
        $validated['status'] = 'upcoming';
        $validated['current_participants'] = 0;
        $validated['views'] = 0;

        $event = Event::create($validated);

        return redirect()->route('events.show', $event)->with('success', 'Event berhasil dibuat!');
    }

 
    public function show(Event $event)
{
    
    $event->increment('views');
    $event->load('user');
    
   
    $isRegistered = false;
    if (auth()->check() && auth()->user()->isPeserta()) {
        $isRegistered = EventRegistration::where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->exists();
    }
    
   
    $relatedEvents = Event::where('category', $event->category)
        ->where('id', '!=', $event->id)
        ->where('status', 'upcoming')
        ->orderBy('event_date', 'asc')
        ->limit(3)
        ->get();
    
    return view('events.show', compact('event', 'relatedEvents', 'isRegistered'));
} 

    
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:seminar,workshop,pelatihan',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'max_participants' => 'required|integer|min:1',
            'event_mode' => 'required|in:online,offline',
            'event_date' => 'required|date',
            'location' => 'nullable|string',
            'registration_link' => 'nullable|url',
            'organizer' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|in:upcoming,ongoing,completed,cancelled',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event berhasil diupdate!');
    }


    public function destroy(Event $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event berhasil dihapus!');
    }

 
    public function registerForm(Event $event)
    {
        if ($event->current_participants >= $event->max_participants) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Maaf, event sudah penuh!');
        }

        return view('events.register', compact('event'));
    }

 
    public function register(Request $request, Event $event)
    {
        if ($event->current_participants >= $event->max_participants) {
            return back()->with('error', 'Maaf, event sudah penuh!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $existingRegistration = EventRegistration::where('event_id', $event->id)
            ->where('email', $validated['email'])
            ->first();

        if ($existingRegistration) {
            return back()->with('error', 'Anda sudah terdaftar untuk event ini!');
        }

        EventRegistration::create([
            'event_id' => $event->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'status' => 'registered',
        ]);

        $event->increment('current_participants');

        return redirect()->route('events.show', $event)
            ->with('success', 'Pendaftaran berhasil! Kami akan mengirimkan konfirmasi ke email Anda.');
    }

 
    public function myRegistrations()
    {
        $registrations = collect([]);
        return view('events.my-registrations', compact('registrations'));
    }
}