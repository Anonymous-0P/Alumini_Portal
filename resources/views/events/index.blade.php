@extends('layouts.app')

@section('title', 'Events - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Events</h1>
            <p class="mt-2 text-gray-600">Discover and participate in alumni events</p>
        </div>
        @if(Auth::user()->isAdmin())
        <a href="{{ route('events.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            <i class="fas fa-plus mr-2"></i>Create Event
        </a>
        @endif
    </div>


    <!-- Event Categories -->
    <div class="mb-8">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <a href="{{ route('events.index') }}" 
                   class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'upcoming' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Upcoming Events
                </a>
                <a href="{{ route('events.past') }}" 
                   class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'past' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Past Events
                </a>
                <a href="{{ route('events.my') }}" 
                   class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm {{ $activeTab === 'my_events' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    My Events
                </a>
            </nav>
        </div>

        <!-- Filters -->
        <form method="GET" action="{{ $activeTab === 'past' ? route('events.past') : ($activeTab === 'my_events' ? route('events.my') : route('events.index')) }}" class="mt-6 bg-white rounded-lg shadow p-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Events</label>
                    <input type="text" 
                           name="search" 
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="Search by title or description..."
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Event Type</label>
                    <select name="event_type" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Types</option>
                        <option value="networking" {{ ($filters['event_type'] ?? '') == 'networking' ? 'selected' : '' }}>Networking</option>
                        <option value="workshop" {{ ($filters['event_type'] ?? '') == 'workshop' ? 'selected' : '' }}>Workshop</option>
                        <option value="seminar" {{ ($filters['event_type'] ?? '') == 'seminar' ? 'selected' : '' }}>Seminar</option>
                        <option value="reunion" {{ ($filters['event_type'] ?? '') == 'reunion' ? 'selected' : '' }}>Reunion</option>
                        <option value="career" {{ ($filters['event_type'] ?? '') == 'career' ? 'selected' : '' }}>Career</option>
                        <option value="conference" {{ ($filters['event_type'] ?? '') == 'conference' ? 'selected' : '' }}>Conference</option>
                        <option value="social" {{ ($filters['event_type'] ?? '') == 'social' ? 'selected' : '' }}>Social</option>
                        <option value="sports" {{ ($filters['event_type'] ?? '') == 'sports' ? 'selected' : '' }}>Sports</option>
                        <option value="cultural" {{ ($filters['event_type'] ?? '') == 'cultural' ? 'selected' : '' }}>Cultural</option>
                        <option value="general" {{ ($filters['event_type'] ?? '') == 'general' ? 'selected' : '' }}>General</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                    <select name="department_id" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ ($filters['department_id'] ?? '') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date Filter</label>
                    <select name="date_filter" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="upcoming" {{ ($filters['date_filter'] ?? '') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="past" {{ ($filters['date_filter'] ?? '') == 'past' ? 'selected' : '' }}>Past Events</option>
                        <option value="today" {{ ($filters['date_filter'] ?? '') == 'today' ? 'selected' : '' }}>Today</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 flex justify-between">
                <a href="{{ route('events.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear Filters</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                    Apply Filters
                </button>
            </div>
        </form>

        <!-- Events List -->
        <div class="mt-8">
            @if($events->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach($events as $event)
                        @if($event->is_featured && $loop->first)
                            <!-- Featured Event -->
                            <div class="lg:col-span-2 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg overflow-hidden">
                                <div class="p-8 text-white">
                                    <div class="flex items-center justify-between mb-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20">
                                            <i class="fas fa-star mr-1"></i> Featured Event
                                        </span>
                                        <span class="text-sm opacity-90">{{ $event->start_at->format('M d, Y') }}</span>
                                    </div>
                                    <h2 class="text-2xl font-bold mb-2">{{ $event->title }}</h2>
                                    <p class="text-blue-100 mb-4">{{ Str::limit($event->description, 150) }}</p>
                                    <div class="flex items-center space-x-6 mb-6">
                                        @if($event->location)
                                            <div class="flex items-center">
                                                <i class="fas fa-map-marker-alt mr-2"></i>
                                                <span>{{ $event->location }}</span>
                                            </div>
                                        @endif
                                        <div class="flex items-center">
                                            <i class="fas fa-clock mr-2"></i>
                                            <span>{{ $event->start_at->format('g:i A') }}@if($event->end_at) - {{ $event->end_at->format('g:i A') }}@endif</span>
                                        </div>
                                        @if($event->max_attendees)
                                            <div class="flex items-center">
                                                <i class="fas fa-users mr-2"></i>
                                                <span>{{ $event->max_attendees }} Max</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="flex space-x-3">
                                        @if(Auth::user()->isAdmin())
                                            <a href="{{ route('events.edit', $event) }}" class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-md font-medium hover:bg-opacity-30">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 bg-opacity-80 text-white px-4 py-2 rounded-md font-medium hover:bg-opacity-100">
                                                    <i class="fas fa-trash mr-1"></i> Delete
                                                </button>
                                            </form>
                                            <a href="{{ route('events.registrations', $event) }}" class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-md font-medium hover:bg-opacity-30">
                                                <i class="fas fa-users mr-1"></i> Manage
                                            </a>
                                        @else
                                            @php
                                                // Use the userRsvps array from controller for My Events tab, otherwise query the database
                                                if ($activeTab === 'my_events' && isset($userRsvps[$event->id])) {
                                                    $rsvpStatus = $userRsvps[$event->id];
                                                    $userRsvp = (object)['status' => $rsvpStatus];
                                                } else {
                                                    $userRsvp = $event->rsvps()->where('user_id', Auth::id())->first();
                                                }
                                            @endphp
                                            @if($userRsvp)
                                                @if($userRsvp->status === 'going')
                                                    <div class="flex items-center space-x-2">
                                                        <span class="bg-green-500 text-white px-4 py-2 rounded-md font-medium">
                                                            <i class="fas fa-check mr-1"></i> Registered
                                                            @if($userRsvp->is_volunteer ?? false)
                                                                <span class="ml-2 text-xs bg-white bg-opacity-20 px-2 py-0.5 rounded">
                                                                    <i class="fas fa-hands-helping"></i> Volunteer
                                                                </span>
                                                            @endif
                                                        </span>
                                                        <form action="{{ route('events.cancel-rsvp', $event) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="bg-red-500 bg-opacity-80 text-white px-4 py-2 rounded-md font-medium hover:bg-opacity-100">
                                                                Cancel
                                                            </button>
                                                        </form>
                                                    </div>
                                                @elseif($userRsvp->status === 'pending')
                                                    <span class="bg-yellow-500 text-white px-4 py-2 rounded-md font-medium">
                                                        <i class="fas fa-clock mr-1"></i> Pending Approval
                                                    </span>
                                                @endif
                                            @elseif($event->isRegistrationOpen())
                                                <div class="relative inline-block" x-data="{ open: false }">
                                                    <button @click="open = !open" type="button" class="bg-white text-blue-600 px-6 py-2 rounded-md font-medium hover:bg-gray-100 flex items-center">
                                                        <i class="fas fa-calendar-plus mr-2"></i> Register Now
                                                        <i class="fas fa-chevron-down ml-2 text-sm"></i>
                                                    </button>
                                                    <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-56 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                                                        <form action="{{ route('events.rsvp', $event) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="is_volunteer" value="0">
                                                            <button type="submit" class="w-full text-left px-4 py-3 hover:bg-gray-50 flex items-center border-b border-gray-100">
                                                                <i class="fas fa-user text-blue-600 mr-3"></i>
                                                                <div>
                                                                    <div class="font-medium text-gray-900">Register as Attendee</div>
                                                                    <div class="text-xs text-gray-500">Participate in the event</div>
                                                                </div>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('events.rsvp', $event) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="is_volunteer" value="1">
                                                            <button type="submit" class="w-full text-left px-4 py-3 hover:bg-gray-50 flex items-center">
                                                                <i class="fas fa-hands-helping text-purple-600 mr-3"></i>
                                                                <div>
                                                                    <div class="font-medium text-gray-900">Register as Volunteer</div>
                                                                    <div class="text-xs text-gray-500">Help organize the event</div>
                                                                </div>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="bg-gray-500 text-white px-4 py-2 rounded-md font-medium">
                                                    <i class="fas fa-times mr-1"></i> Registration Closed
                                                </span>
                                            @endif
                                        @endif
                                        <a href="{{ route('events.show', $event) }}" class="bg-white bg-opacity-20 text-white px-4 py-2 rounded-md font-medium hover:bg-opacity-30">
                                            <i class="fas fa-eye mr-1"></i> View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else

                            <!-- Regular Event -->
                            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        @php
                                            $typeColors = [
                                                'networking' => 'bg-purple-100 text-purple-800',
                                                'workshop' => 'bg-green-100 text-green-800',
                                                'seminar' => 'bg-yellow-100 text-yellow-800',
                                                'reunion' => 'bg-red-100 text-red-800',
                                                'career' => 'bg-blue-100 text-blue-800',
                                                'conference' => 'bg-indigo-100 text-indigo-800',
                                                'social' => 'bg-pink-100 text-pink-800',
                                                'sports' => 'bg-orange-100 text-orange-800',
                                                'cultural' => 'bg-teal-100 text-teal-800',
                                                'general' => 'bg-gray-100 text-gray-800'
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $typeColors[$event->event_type] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($event->event_type) }}
                                        </span>
                                        <span class="text-sm text-gray-500">{{ $event->start_at->format('M d, Y') }}</span>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $event->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($event->description, 120) }}</p>
                                    
                                    <div class="space-y-2 mb-4">
                                        @if($event->location)
                                            <div class="flex items-center text-sm text-gray-600">
                                                <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                                                <span>{{ $event->location }}</span>
                                            </div>
                                        @endif
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-clock w-4 mr-2"></i>
                                            <span>{{ $event->start_at->format('g:i A') }}@if($event->end_at) - {{ $event->end_at->format('g:i A') }}@endif</span>
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-users w-4 mr-2"></i>
                                            <span>{{ $event->rsvps()->where('status', 'going')->count() }} registered</span>
                                        </div>
                                        @if($event->end_at < now() && $event->story_count > 0)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-book-open w-4 mr-2"></i>
                                            <span>{{ $event->story_count }} {{ Str::plural('story', $event->story_count) }}</span>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex space-x-2">
                                        @if(Auth::user()->isAdmin())
                                            <a href="{{ route('events.edit', $event) }}" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 text-center">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-700">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            @php
                                                // Use the userRsvps array from controller for My Events tab, otherwise query the database
                                                if ($activeTab === 'my_events' && isset($userRsvps[$event->id])) {
                                                    $rsvpStatus = $userRsvps[$event->id];
                                                    $userRsvp = (object)['status' => $rsvpStatus];
                                                } else {
                                                    $userRsvp = $event->rsvps()->where('user_id', Auth::id())->first();
                                                }
                                            @endphp
                                            @if($userRsvp)
                                                @if($userRsvp->status === 'going')
                                                    <span class="flex-1 bg-green-600 text-white px-3 py-2 rounded-md text-sm font-medium text-center">
                                                        <i class="fas fa-check mr-1"></i> Registered
                                                        @if($userRsvp->is_volunteer ?? false)
                                                            <i class="fas fa-hands-helping ml-1" title="Volunteer"></i>
                                                        @endif
                                                    </span>
                                                @elseif($userRsvp->status === 'pending')
                                                    <span class="flex-1 bg-yellow-600 text-white px-3 py-2 rounded-md text-sm font-medium text-center">
                                                        <i class="fas fa-clock mr-1"></i> Pending
                                                    </span>
                                                @endif
                                            @elseif($event->isRegistrationOpen())
                                                <div class="flex-1 relative" x-data="{ open: false }">
                                                    <button @click="open = !open" type="button" class="w-full bg-blue-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 flex items-center justify-center">
                                                        <i class="fas fa-calendar-plus mr-1"></i> Register
                                                        <i class="fas fa-chevron-down ml-1 text-xs"></i>
                                                    </button>
                                                    <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-full bg-white rounded-md shadow-lg z-10 border border-gray-200">
                                                        <form action="{{ route('events.rsvp', $event) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="is_volunteer" value="0">
                                                            <button type="submit" class="w-full text-left px-3 py-2 hover:bg-gray-50 flex items-center border-b border-gray-100">
                                                                <i class="fas fa-user text-blue-600 mr-2 text-sm"></i>
                                                                <div class="text-xs">
                                                                    <div class="font-medium text-gray-900">As Attendee</div>
                                                                </div>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('events.rsvp', $event) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="is_volunteer" value="1">
                                                            <button type="submit" class="w-full text-left px-3 py-2 hover:bg-gray-50 flex items-center">
                                                                <i class="fas fa-hands-helping text-purple-600 mr-2 text-sm"></i>
                                                                <div class="text-xs">
                                                                    <div class="font-medium text-gray-900">As Volunteer</div>
                                                                </div>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="flex-1 bg-gray-500 text-white px-3 py-2 rounded-md text-sm font-medium text-center">
                                                    <i class="fas fa-times mr-1"></i> Closed
                                                </span>
                                            @endif
                                        @endif
                                        <a href="{{ route('events.show', $event) }}" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">No events found</h3>
                    <p class="text-gray-500 mb-4">
                        @if(!empty($filters['search']) || !empty($filters['event_type']) || !empty($filters['department_id']))
                            Try adjusting your search criteria or filters.
                        @else
                            There are no events scheduled at the moment.
                        @endif
                    </p>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('events.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-plus mr-2"></i>Create First Event
                        </a>
                    @else
                        <a href="{{ route('events.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            Clear Filters
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($events->hasPages())
            <div class="mt-8">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
