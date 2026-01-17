<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\Department;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    /**
     * Display a listing of events
     */
    public function index(Request $request) 
    {
        // Determine active tab
        $activeTab = $request->get('tab', 'upcoming');
        
        return $this->getEventsByTab($request, $activeTab);
    }
    
    /**
     * Display past events
     */
    public function pastEvents(Request $request)
    {
        return $this->getEventsByTab($request, 'past');
    }
    
    /**
     * Display my events (events the user has RSVPed to)
     */
    public function myEvents(Request $request)
    {
        return $this->getEventsByTab($request, 'my_events');
    }
    
    /**
     * Get events based on tab selection
     */
    private function getEventsByTab(Request $request, $activeTab)
    {
        $query = Event::with(['creator', 'department'])
            ->where('institution_id', app('current_institution'));

        // Role-based filtering
        $user = Auth::user();
        
        // Chapter admin filtering - show events in their assigned city OR events they created
        if ($user->role === 'chapter_admin') {
            if ($user->assigned_city) {
                $query->where(function($q) use ($user) {
                    $q->where('city', $user->assigned_city)
                      ->orWhere('created_by', $user->id); // Can see events they created
                });
            }
            // If no city assigned, show all events (they can still manage events)
        }
        
        // Department admin filtering - only show events for their department
        if ($user->role === 'department_admin') {
            // Department admins can only see events for their department
            $query->where(function($q) use ($user) {
                $q->where('target_type', 'department')
                  ->where('target_id', $user->department_id)
                  ->orWhere('target_type', 'all')
                  ->orWhere('created_by', $user->id); // Can see events they created
            });
        }

        // Filter by event type
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        // Filter by department (only for super admins and regular users)
        if ($request->filled('department_id') && $user->role !== 'department_admin') {
            $query->where('target_id', $request->department_id);
        }

        // Apply tab-specific filters
        switch ($activeTab) {
            case 'past':
                $query->where('end_at', '<', now());
                $query->orderBy('end_at', 'desc'); // Most recent past events first
                break;
                
            case 'my_events':
                // Get events the user has RSVPed to
                $userEventIds = EventRsvp::where('user_id', Auth::id())
                    ->pluck('event_id')
                    ->toArray();
                $query->whereIn('id', $userEventIds);
                $query->orderBy('start_at', 'desc'); // Upcoming first, then past
                break;
                
            case 'upcoming':
            default:
                // Default to upcoming events
                $query->where('start_at', '>=', now());
                $query->orderBy('start_at', 'asc'); // Soonest first
                break;
        }
        
        // Additional date filters (if specified)
        if ($request->filled('date_filter') && $activeTab !== 'past' && $activeTab !== 'my_events') {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('start_at', today());
                    break;
                case 'this_week':
                    $query->whereBetween('start_at', [now(), now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $query->whereBetween('start_at', [now(), now()->endOfMonth()]);
                    break;
            }
        }
        
        // Search by title or description
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }
        
        // Get paginated results
        $events = $query->paginate(9)->withQueryString();
        
        // Get all event types for filter
        $eventTypes = Event::distinct()->pluck('event_type');
        
        // Get all departments for filter
        $departments = Department::where('institution_id', app('current_institution'))->get();
        
        // Get user RSVPs for the "My Events" tab
        $userRsvps = [];
        if ($activeTab === 'my_events') {
            $userRsvps = EventRsvp::where('user_id', Auth::id())
                ->pluck('status', 'event_id')
                ->toArray();
        }
        
        return view('events.index', [
            'events' => $events,
            'eventTypes' => $eventTypes,
            'departments' => $departments,
            'filters' => $request->only(['search', 'event_type', 'department_id', 'date_filter']),
            'activeTab' => $activeTab,
            'userRsvps' => $userRsvps,
        ]);
    }

    /**
     * Show the form for creating a new event
     */
    public function create()
    {
        // Only admins can create events
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can create events.');
        }

        $user = Auth::user();
        $departments = collect();
        
        // Department admins can only create events for their department
        if ($user->role === 'department_admin') {
            $departments = collect([$user->department]);
        } else {
            // Super admins can create events for any department
            $departments = \App\Models\Department::where('institution_id', app('current_institution'))->get();
        }

        return view('events.create', compact('departments'));
    }

    /**
     * Store a newly created event
     */
    public function store(Request $request)
    {
        // Only admins can create events
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can create events.');
        }

        $this->validateEvent($request);

        $user = Auth::user();
        
        // Chapter admins can only create events in their assigned city
        if ($user->role === 'chapter_admin') {
            if (!$user->assigned_city) {
                abort(403, 'Chapter admin must have an assigned city.');
            }
            // Force the city to be the chapter admin's assigned city
            $city = $user->assigned_city;
        } else {
            $city = $request->city;
        }
        
        // Department admins can only create events for their department
        if ($user->role === 'department_admin') {
            // Force department targeting for department admins
            $targetType = 'department';
            $targetId = $user->department_id;
            
            // Validate that department admin is not trying to create events for other departments
            if ($request->target_type === 'department' && $request->target_id != $user->department_id) {
                abort(403, 'You can only create events for your own department.');
            }
        } else {
            // Super admins can create events with any targeting
            $targetType = $request->target_type ?? 'all';
            $targetId = $request->target_type === 'department' ? $request->target_id : null;
        }

        $event = Event::create([
            'institution_id' => app('current_institution'),
            'title' => $request->title,
            'event_type' => $request->event_type,
            'description' => $request->description,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
            'location' => $request->location,
            'address' => $request->address,
            'city' => $city,
            'state' => $request->state,
            'country' => $request->country ?? 'India',
            'pincode' => $request->pincode,
            'max_attendees' => $request->max_attendees,
            'registration_deadline' => $request->registration_deadline,
            'registration_start_at' => $request->registration_start_at,
            'registration_end_at' => $request->registration_end_at,
            'department_id' => $request->department_id,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'created_by' => Auth::id(),
            'is_featured' => $request->boolean('is_featured'),
            'requires_approval' => $request->boolean('requires_approval'),
        ]);

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully!');
    }

    /**
     * Display the specified event
     */
    public function show(Event $event)
    {
        $this->authorizeInstitution($event);
        
        // Load relationships
        $event->load(['creator', 'department', 'rsvps.user']);
        
        // Get user's RSVP status if authenticated
        $userRsvp = null;
        if (Auth::check()) {
            $userRsvp = $event->rsvps()->where('user_id', Auth::id())->first();
        }

        // Get registration statistics
        $stats = [
            'total_registered' => $event->rsvps()->where('status', 'going')->count(),
            'pending_approval' => $event->requires_approval ? 
                $event->rsvps()->where('status', 'pending')->count() : 0,
            'spots_remaining' => $event->max_attendees ? 
                $event->max_attendees - $event->rsvps()->where('status', 'going')->count() : null,
        ];

        return view('events.show', compact('event', 'userRsvp', 'stats'));
    }

    /**
     * Show the form for editing the specified event
     */
    public function edit(Event $event)
    {
        $this->authorizeInstitution($event);
        
        // Only admins can edit events
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can edit events.');
        }

        $user = Auth::user();
        
        // Department admins can only edit events for their department
        if ($user->role === 'department_admin') {
            if ($event->target_type === 'department' && $event->target_id !== $user->department_id) {
                abort(403, 'You can only edit events for your own department.');
            }
            if ($event->created_by !== $user->id && $event->target_type !== 'all') {
                abort(403, 'You can only edit events you created or events for your department.');
            }
        }

        $departments = collect();
        
        // Department admins can only see their department
        if ($user->role === 'department_admin') {
            $departments = collect([$user->department]);
        } else {
            // Super admins can see all departments
            $departments = Department::where('institution_id', app('current_institution'))
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        return view('events.edit', compact('event', 'departments'));
    }

    /**
     * Update the specified event
     */
    public function update(Request $request, Event $event)
    {
        $this->authorizeInstitution($event);
        
        // Only admins can update events
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can update events.');
        }

        $this->validateEvent($request);

        $user = Auth::user();
        
        // Chapter admins can only update events in their assigned city
        if ($user->role === 'chapter_admin') {
            if (!$user->assigned_city) {
                abort(403, 'Chapter admin must have an assigned city.');
            }
            // Verify the event belongs to their city
            if ($event->city !== $user->assigned_city) {
                abort(403, 'You can only update events in your assigned city.');
            }
            // Force the city to be the chapter admin's assigned city
            $city = $user->assigned_city;
        } else {
            $city = $request->city;
        }
        
        // Department admins can only update events for their department
        if ($user->role === 'department_admin') {
            if ($event->target_type === 'department' && $event->target_id !== $user->department_id) {
                abort(403, 'You can only update events for your own department.');
            }
            if ($event->created_by !== $user->id && $event->target_type !== 'all') {
                abort(403, 'You can only update events you created or events for your department.');
            }
            
            // Force department targeting for department admins
            $targetType = 'department';
            $targetId = $user->department_id;
            
            // Validate that department admin is not trying to change to other departments
            if ($request->target_type === 'department' && $request->target_id != $user->department_id) {
                abort(403, 'You can only create events for your own department.');
            }
        } else {
            // Super admins can update events with any targeting
            $targetType = $request->target_type ?? 'all';
            $targetId = $request->target_type === 'department' ? $request->target_id : null;
        }

        $event->update([
            'title' => $request->title,
            'event_type' => $request->event_type,
            'description' => $request->description,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
            'location' => $request->location,
            'address' => $request->address,
            'city' => $city,
            'state' => $request->state,
            'country' => $request->country ?? 'India',
            'pincode' => $request->pincode,
            'max_attendees' => $request->max_attendees,
            'registration_deadline' => $request->registration_deadline,
            'registration_start_at' => $request->registration_start_at,
            'registration_end_at' => $request->registration_end_at,
            'department_id' => $request->department_id,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'is_featured' => $request->boolean('is_featured'),
            'requires_approval' => $request->boolean('requires_approval'),
        ]);

        return redirect()->route('events.show', $event)
            ->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified event
     */
    public function destroy(Event $event)
    {
        $this->authorizeInstitution($event);
        
        // Only admins can delete events
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only administrators can delete events.');
        }

        $user = Auth::user();
        
        // Department admins can only delete events for their department
        if ($user->role === 'department_admin') {
            if ($event->target_type === 'department' && $event->target_id !== $user->department_id) {
                abort(403, 'You can only delete events for your own department.');
            }
            if ($event->created_by !== $user->id && $event->target_type !== 'all') {
                abort(403, 'You can only delete events you created or events for your department.');
            }
        }

        // Check if event has registrations
        if ($event->rsvps()->count() > 0) {
            return redirect()->route('events.index')
                ->with('error', 'Cannot delete event with existing registrations. Please cancel registrations first.');
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully!');
    }

    /**
     * Handle event registration/RSVP
     */
    public function rsvp(Request $request, Event $event)
    {
        $this->authorizeInstitution($event);
        
        $user = Auth::user();
        
        // Check if registration is still open
        if ($event->registration_deadline && now() > $event->registration_deadline) {
            return back()->with('error', 'Registration deadline has passed.');
        }

        // Check if event is full
        if ($event->max_attendees) {
            $currentRegistrations = $event->rsvps()->where('status', 'going')->count();
            if ($currentRegistrations >= $event->max_attendees) {
                return back()->with('error', 'Event is full. Registration closed.');
            }
        }

        // Determine RSVP status
        $status = $event->requires_approval ? 'pending' : 'going';
        
        // Check if user wants to volunteer
        $isVolunteer = $request->boolean('is_volunteer', false);

        // Create or update RSVP
        $rsvp = $user->rsvps()->updateOrCreate(
            ['event_id' => $event->id],
            [
                'status' => $status,
                'is_volunteer' => $isVolunteer
            ]
        );

        // Create notification for super admins about new registration
        if ($rsvp->wasRecentlyCreated) {
            Notification::createEventRegistration(
                $event->id,
                $user->id,
                $event->title,
                $user->name
            );
            
            // Create a unique notification for browser popup
            // We'll use session flash data with a unique ID to prevent duplicates
            $notificationData = [
                'type' => 'event_registration',
                'title' => 'New Event Registration',
                'message' => "{$user->name} registered for event: {$event->title}",
                'action_url' => route('events.registrations', $event->id),
                'notification_id' => 'event_reg_' . $event->id . '_' . $user->id . '_' . time(),
                'timestamp' => now()->timestamp
            ];
            
            // Store in session flash data
            session()->flash('browser_notification', $notificationData);
            session()->flash('show_notification_popup', true); // Force show popup
            
            // Store notification data in cache for 5 minutes so other admins can access it
            // This allows admins who are already logged in to receive the notification
            $cacheKey = 'event_registration_' . $event->id . '_' . $user->id . '_' . time();
            \Cache::put($cacheKey, $notificationData, now()->addMinutes(5));
            
            // Store the latest notification key in a known location for polling
            \Cache::put('latest_event_registration', $cacheKey, now()->addMinutes(5));
            
            // Log for debugging
            \Log::info('Browser notification data set', [
                'notification' => $notificationData,
                'user_id' => $user->id,
                'event_id' => $event->id,
                'cache_key' => $cacheKey
            ]);
            
            // Find all super admins to notify
            $superAdmins = \App\Models\User::where('role', 'super_admin')->get();
            \Log::info('Found ' . $superAdmins->count() . ' super admins to notify');
            
            // Create a database notification for each super admin
            foreach ($superAdmins as $admin) {
                \Log::info('Creating notification for admin: ' . $admin->id);
                
                // Create a database notification
                $dbNotification = new \App\Models\Notification([
                    'user_id' => $admin->id,
                    'type' => 'event_registration',
                    'title' => 'New Event Registration',
                    'message' => "{$user->name} registered for event: {$event->title}",
                    'data' => json_encode([
                        'event_id' => $event->id,
                        'user_id' => $user->id,
                        'event_title' => $event->title,
                        'user_name' => $user->name
                    ]),
                    'is_read' => false,
                    'action_url' => route('events.registrations', $event->id),
                    'icon' => 'fa-calendar-check',
                    'priority' => 'high'
                ]);
                
                $dbNotification->save();
                \Log::info('Created notification ID: ' . $dbNotification->id);
            }
        }

        $message = $event->requires_approval ? 
            'Registration submitted! Waiting for approval.' : 
            'Successfully registered for the event!';

        return back()->with('success', $message);
    }

    /**
     * Cancel event registration
     */
    public function cancelRsvp(Event $event)
    {
        $this->authorizeInstitution($event);
        
        $user = Auth::user();
        $user->rsvps()->where('event_id', $event->id)->delete();

        return back()->with('success', 'Registration cancelled successfully.');
    }

    /**
     * Manage event registrations (Super Admin only)
     */
    public function manageRegistrations(Request $request, Event $event)
    {
        $this->authorizeInstitution($event);
        
        // Only super admins can view registrations
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only super administrators can view event registrations.');
        }

        $query = $event->rsvps()->with('user');

        // Filter by search term
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('usn', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Handle export requests
        if ($request->filled('export')) {
            return $this->exportRegistrations($event, $query->get(), $request->export);
        }

        $registrations = $query->orderBy('created_at', 'desc')->get();

        return view('events.registrations', compact('event', 'registrations'));
    }

    /**
     * Update registration status (Super Admin only)
     */
    public function updateRegistration(Request $request, Event $event, EventRsvp $rsvp)
    {
        $this->authorizeInstitution($event);
        
        // Only super admins can update registration status
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only super administrators can update registration status.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:going,rejected,pending'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $rsvp->update(['status' => $request->status]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Registration status updated successfully',
                    'registration' => $rsvp->load('user')
                ]);
            }

            return back()->with('success', 'Registration status updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Failed to update registration status', [
                'rsvp_id' => $rsvp->id,
                'event_id' => $event->id,
                'error' => $e->getMessage()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update registration status'
                ], 500);
            }

            return back()->with('error', 'Failed to update registration status');
        }
    }

    /**
     * Export event registrations
     */
    protected function exportRegistrations(Event $event, $registrations, $format)
    {
        $filename = "event-{$event->id}-registrations-" . now()->format('Y-m-d');

        if ($format === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
            ];

            $callback = function() use ($registrations) {
                $file = fopen('php://output', 'w');
                
                // CSV Headers
                fputcsv($file, [
                    'Name', 'Email', 'USN', 'Status', 'Volunteer', 'Graduation Year', 
                    'Current Company', 'Current Position', 'Phone', 'Registered At'
                ]);

                // CSV Data
                foreach ($registrations as $registration) {
                    fputcsv($file, [
                        $registration->user->name,
                        $registration->user->email,
                        $registration->user->usn,
                        ucfirst($registration->status),
                        $registration->is_volunteer ? 'Yes' : 'No',
                        $registration->user->graduation_year,
                        $registration->user->current_company,
                        $registration->user->current_position,
                        $registration->user->phone,
                        $registration->created_at->format('Y-m-d H:i:s')
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // For PDF export, you would implement PDF generation here
        // For now, return CSV as fallback
        return $this->exportRegistrations($event, $registrations, 'csv');
    }

    // Removed the triggerBrowserNotification method as we now use cookies instead

    /**
     * Validate event data
     */
    protected function validateEvent(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'event_type' => 'required|in:networking,workshop,seminar,reunion,career,conference,social,sports,cultural,general',
            'description' => 'nullable|string',
            'start_at' => 'required|date|after:now',
            'end_at' => 'nullable|date|after:start_at',
            'location' => 'nullable|string|max:255',
            'max_attendees' => 'nullable|integer|min:1',
            'registration_deadline' => 'nullable|date|before:start_at',
            'registration_start_at' => 'nullable|date|after_or_equal:now',
            'registration_end_at' => 'nullable|date|after:registration_start_at|before:start_at',
            'target_type' => 'required|in:all,department',
            'target_id' => 'nullable|exists:departments,id',
            'is_featured' => 'boolean',
            'requires_approval' => 'boolean',
        ], [
            'event_type.required' => 'Please select an event type.',
            'start_at.after' => 'Event start time must be in the future.',
            'end_at.after' => 'Event end time must be after start time.',
            'registration_deadline.before' => 'Registration deadline must be before event start time.',
            'registration_start_at.after_or_equal' => 'Registration start time must be now or in the future.',
            'registration_end_at.after' => 'Registration end time must be after registration start time.',
            'registration_end_at.before' => 'Registration end time must be before event start time.',
        ]);
    }

    /**
     * Check if user can access event from current institution
     */
    protected function authorizeInstitution($model)
    {
        if ($model->institution_id != app('current_institution')) {
            abort(403, 'You do not have permission to access this event.');
        }
    }
}
