@extends('layouts.app')

@section('title', $event->title . ' - Alumni Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-3 mb-4">
            <a href="{{ route('events.index') }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">{{ $event->title }}</h1>
        </div>
        
        <!-- Event Type Badge -->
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
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $typeColors[$event->event_type] ?? 'bg-gray-100 text-gray-800' }}">
            {{ ucfirst($event->event_type) }}
        </span>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Event Details -->
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Event Details</h2>
                    
                    <!-- Event Info -->
                    <div class="space-y-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-calendar text-blue-600 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-900">Date & Time</p>
                                <p class="text-gray-600">
                                    {{ $event->start_at->format('l, F j, Y') }} at {{ $event->start_at->format('g:i A') }}
                                    @if($event->end_at)
                                        - {{ $event->end_at->format('g:i A') }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($event->location || $event->address || $event->city)
                            <div class="flex items-start">
                                <i class="fas fa-map-marker-alt text-blue-600 mt-1 mr-3"></i>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Location</p>
                                    <div class="text-gray-600">
                                        @if($event->location)
                                            <p class="font-medium">{{ $event->location }}</p>
                                        @endif
                                        @if($event->address)
                                            <p>{{ $event->address }}</p>
                                        @endif
                                        @if($event->city || $event->state || $event->pincode)
                                            <p>
                                                @if($event->city){{ $event->city }}@endif
                                                @if($event->state), {{ $event->state }}@endif
                                                @if($event->pincode) - {{ $event->pincode }}@endif
                                            </p>
                                        @endif
                                        @if($event->country && $event->country !== 'India')
                                            <p>{{ $event->country }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start">
                            <i class="fas fa-users text-blue-600 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-900">Target Audience</p>
                                <p class="text-gray-600">
                                    @if($event->target_type === 'all')
                                        All Alumni
                                    @else
                                        {{ $event->department->name ?? 'Specific Department' }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if($event->registration_deadline)
                            <div class="flex items-start">
                                <i class="fas fa-clock text-blue-600 mt-1 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-900">Registration Deadline</p>
                                    <p class="text-gray-600">{{ $event->registration_deadline->format('F j, Y g:i A') }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start">
                            <i class="fas fa-user text-blue-600 mt-1 mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-900">Organized by</p>
                                <p class="text-gray-600">{{ $event->creator->name ?? 'Alumni Portal' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($event->description)
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-3">About This Event</h3>
                            <div class="prose prose-sm max-w-none text-gray-600">
                                {!! nl2br(e($event->description)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Admin Actions -->
            @if(Auth::user()->isAdmin())
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Admin Actions</h3>
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('events.edit', $event) }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-edit mr-2"></i>Edit Event
                            </a>
                            
                            @if(Auth::user()->isSuperAdmin())
                            <a href="{{ route('events.registrations', $event) }}" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                <i class="fas fa-users mr-2"></i>View Registrations ({{ $event->rsvps->count() }})
                            </a>
                            @endif
                            
                            <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this event? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                    <i class="fas fa-trash mr-2"></i>Delete Event
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Stories Card -->
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Event Stories 
                        @if($event->story_count > 0)
                        <span class="text-sm font-normal text-gray-600">({{ $event->story_count }})</span>
                        @endif
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        @if($event->end_at < now())
                            Share your experience or view stories from this event.
                        @else
                            Stories will be available after the event ends.
                        @endif
                    </p>
                    <div class="flex justify-center">
                        <a href="{{ route('events.stories.index', $event->id) }}" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium text-center">
                            <i class="fas fa-book-open mr-2"></i>View Stories
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Registration Card -->
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Registration</h3>
                    
                    <!-- Registration Stats -->
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Registered:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $stats['total_registered'] }}</span>
                        </div>
                        
                        @if($event->max_attendees)
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Capacity:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $event->max_attendees }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Available:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $stats['spots_remaining'] ?? 'Unlimited' }}</span>
                            </div>
                        @endif

                        @if($stats['pending_approval'] > 0)
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Pending Approval:</span>
                                <span class="text-sm font-medium text-yellow-600">{{ $stats['pending_approval'] }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Registration Actions for Alumni -->
                    @if(!Auth::user()->isAdmin())
                        @if($userRsvp)
                            @if($userRsvp->status === 'going')
                                <div class="text-center">
                                    <div class="bg-green-50 border border-green-200 rounded-md p-4 mb-4">
                                        <i class="fas fa-check-circle text-green-600 text-2xl mb-2"></i>
                                        <p class="text-green-800 font-medium">You're registered!</p>
                                        <p class="text-green-600 text-sm">We'll send you event details via email.</p>
                                        @if($userRsvp->is_volunteer)
                                            <div class="mt-2 flex items-center justify-center">
                                                <i class="fas fa-hands-helping text-green-600 mr-2"></i>
                                                <span class="text-green-700 text-sm font-medium">Registered as Volunteer</span>
                                            </div>
                                        @endif
                                    </div>
                                    <form action="{{ route('events.cancel-rsvp', $event) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium" onclick="return confirm('Are you sure you want to cancel your registration?')">
                                            Cancel Registration
                                        </button>
                                    </form>
                                </div>
                            @elseif($userRsvp->status === 'pending')
                                <div class="text-center">
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-4">
                                        <i class="fas fa-clock text-yellow-600 text-2xl mb-2"></i>
                                        <p class="text-yellow-800 font-medium">Registration Pending</p>
                                        <p class="text-yellow-600 text-sm">Your registration is awaiting approval.</p>
                                    </div>
                                    <form action="{{ route('events.cancel-rsvp', $event) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                            Cancel Request
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @elseif($event->isRegistrationOpen())
                            <form action="{{ route('events.rsvp', $event) }}" method="POST">
                                @csrf
                                
                                <!-- Volunteer Option -->
                                <div class="mb-4 bg-blue-50 border border-blue-200 rounded-md p-3">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_volunteer" value="1" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">
                                            <i class="fas fa-hands-helping text-blue-600 mr-1"></i>
                                            <strong>I want to volunteer for this event</strong>
                                        </span>
                                    </label>
                                    <p class="text-xs text-gray-600 mt-1 ml-6">Help organize and support the event</p>
                                </div>
                                
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium">
                                    <i class="fas fa-calendar-plus mr-2"></i>Register for Event
                                </button>
                            </form>
                            @if($event->requires_approval)
                                <p class="text-xs text-gray-500 mt-2 text-center">
                                    <i class="fas fa-info-circle mr-1"></i>Registration requires approval
                                </p>
                            @endif
                        @else
                            <div class="text-center">
                                <div class="bg-gray-50 border border-gray-200 rounded-md p-4">
                                    <i class="fas fa-times-circle text-gray-400 text-2xl mb-2"></i>
                                    <p class="text-gray-600 font-medium">Registration Closed</p>
                                    <p class="text-gray-500 text-sm">
                                        @if($event->registration_deadline && now() > $event->registration_deadline)
                                            Registration deadline has passed.
                                        @elseif($event->isFull())
                                            Event is at full capacity.
                                        @else
                                            Event has already started.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Event Status -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Event Status</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            @if($event->status === 'upcoming')
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-600">Upcoming Event</span>
                            @elseif($event->status === 'ongoing')
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-600">Event in Progress</span>
                            @else
                                <div class="w-3 h-3 bg-gray-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-600">Event Completed</span>
                            @endif
                        </div>
                        
                        @if($event->is_featured)
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-600">Featured Event</span>
                            </div>
                        @endif
                        
                        @if($event->requires_approval)
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-orange-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-600">Requires Approval</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
