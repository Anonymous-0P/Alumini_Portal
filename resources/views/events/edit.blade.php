@extends('layouts.app')

@section('title', 'Edit Event - Alumni Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-3 mb-4">
            <a href="{{ route('events.index') }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Edit Event</h1>
        </div>
        <p class="text-gray-600">Update event details and settings</p>
    </div>

    <!-- Form -->
    <div class="bg-white shadow rounded-lg">
        <form action="{{ route('events.update', $event) }}" method="POST" class="space-y-6 p-6">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                
                <div class="grid grid-cols-1 gap-6">
                    <!-- Event Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Event Title *</label>
                        <input type="text" 
                               name="title" 
                               id="title" 
                               value="{{ old('title', $event->title) }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror"
                               placeholder="e.g., Annual Alumni Meet 2024"
                               required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Event Type -->
                    <div>
                        <label for="event_type" class="block text-sm font-medium text-gray-700 mb-2">Event Type *</label>
                        <select name="event_type" 
                                id="event_type" 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('event_type') border-red-500 @enderror"
                                required>
                            <option value="">Select Event Type</option>
                            <option value="networking" {{ old('event_type', $event->event_type) == 'networking' ? 'selected' : '' }}>Networking</option>
                            <option value="workshop" {{ old('event_type', $event->event_type) == 'workshop' ? 'selected' : '' }}>Workshop</option>
                            <option value="seminar" {{ old('event_type', $event->event_type) == 'seminar' ? 'selected' : '' }}>Seminar</option>
                            <option value="reunion" {{ old('event_type', $event->event_type) == 'reunion' ? 'selected' : '' }}>Reunion</option>
                            <option value="career" {{ old('event_type', $event->event_type) == 'career' ? 'selected' : '' }}>Career</option>
                            <option value="conference" {{ old('event_type', $event->event_type) == 'conference' ? 'selected' : '' }}>Conference</option>
                            <option value="social" {{ old('event_type', $event->event_type) == 'social' ? 'selected' : '' }}>Social</option>
                            <option value="sports" {{ old('event_type', $event->event_type) == 'sports' ? 'selected' : '' }}>Sports</option>
                            <option value="cultural" {{ old('event_type', $event->event_type) == 'cultural' ? 'selected' : '' }}>Cultural</option>
                            <option value="general" {{ old('event_type', $event->event_type) == 'general' ? 'selected' : '' }}>General</option>
                        </select>
                        @error('event_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Department -->
                    <div>
                        <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select name="department_id" 
                                id="department_id" 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('department_id') border-red-500 @enderror">
                            <option value="">Select Department (Optional)</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id', $event->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Optionally associate this event with a specific department</p>
                    </div>

                    <!-- Event Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4"
                                  class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                                  placeholder="Describe your event, what attendees can expect, agenda, etc.">{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Venue Name</label>
                        <input type="text" 
                               name="location" 
                               id="location" 
                               value="{{ old('location', $event->location) }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('location') border-red-500 @enderror"
                               placeholder="e.g., Main Auditorium, Campus or Online">
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Address Details -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Address Details</h3>
                
                <div class="grid grid-cols-1 gap-6">
                    <!-- Street Address -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Street Address</label>
                        <input type="text" 
                               name="address" 
                               id="address" 
                               value="{{ old('address', $event->address) }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('address') border-red-500 @enderror"
                               placeholder="e.g., 123 Main Street, Building A">
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- City -->
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                            <input type="text" 
                                   name="city" 
                                   id="city" 
                                   value="{{ old('city', $event->city ?? (Auth::user()->role === 'chapter_admin' ? Auth::user()->assigned_city : '')) }}"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('city') border-red-500 @enderror"
                                   placeholder="e.g., Bangalore"
                                   {{ Auth::user()->role === 'chapter_admin' ? 'readonly' : '' }}
                                   required>
                            @if(Auth::user()->role === 'chapter_admin')
                                <p class="mt-1 text-sm text-gray-500">City is set to your assigned location</p>
                            @endif
                            @error('city')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- State -->
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-2">State</label>
                            <input type="text" 
                                   name="state" 
                                   id="state" 
                                   value="{{ old('state', $event->state) }}"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('state') border-red-500 @enderror"
                                   placeholder="e.g., Karnataka">
                            @error('state')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Country -->
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-2">Country</label>
                            <input type="text" 
                                   name="country" 
                                   id="country" 
                                   value="{{ old('country', $event->country ?? 'India') }}"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('country') border-red-500 @enderror"
                                   placeholder="e.g., India">
                            @error('country')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pincode -->
                        <div>
                            <label for="pincode" class="block text-sm font-medium text-gray-700 mb-2">Pincode</label>
                            <input type="text" 
                                   name="pincode" 
                                   id="pincode" 
                                   value="{{ old('pincode', $event->pincode) }}"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('pincode') border-red-500 @enderror"
                                   placeholder="e.g., 560001">
                            @error('pincode')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Date & Time -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Date & Time</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Start Date & Time -->
                    <div>
                        <label for="start_at" class="block text-sm font-medium text-gray-700 mb-2">Start Date & Time *</label>
                        <input type="text" 
                               name="start_at" 
                               id="start_at" 
                               value="{{ old('start_at', $event->start_at->format('Y-m-d H:i')) }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('start_at') border-red-500 @enderror"
                               placeholder="Select date and time"
                               required>
                        @error('start_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- End Date & Time -->
                    <div>
                        <label for="end_at" class="block text-sm font-medium text-gray-700 mb-2">End Date & Time</label>
                        <input type="text" 
                               name="end_at" 
                               id="end_at" 
                               value="{{ old('end_at', $event->end_at ? $event->end_at->format('Y-m-d H:i') : '') }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('end_at') border-red-500 @enderror"
                               placeholder="Select date and time">
                        @error('end_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Registration Settings -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Registration Settings</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Max Attendees -->
                    <div>
                        <label for="max_attendees" class="block text-sm font-medium text-gray-700 mb-2">Maximum Attendees</label>
                        <input type="number" 
                               name="max_attendees" 
                               id="max_attendees" 
                               value="{{ old('max_attendees', $event->max_attendees) }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('max_attendees') border-red-500 @enderror"
                               placeholder="Leave empty for unlimited"
                               min="1">
                        <p class="mt-1 text-sm text-gray-500">Leave empty for unlimited capacity</p>
                        @error('max_attendees')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Registration Start Date -->
                    <div>
                        <label for="registration_start_at" class="block text-sm font-medium text-gray-700 mb-2">Registration Start Date</label>
                        <input type="text" 
                               name="registration_start_at" 
                               id="registration_start_at" 
                               value="{{ old('registration_start_at', $event->registration_start_at ? $event->registration_start_at->format('Y-m-d H:i') : '') }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('registration_start_at') border-red-500 @enderror"
                               placeholder="Select date and time">
                        <p class="mt-1 text-sm text-gray-500">When registration opens</p>
                        @error('registration_start_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Registration End Date -->
                    <div>
                        <label for="registration_end_at" class="block text-sm font-medium text-gray-700 mb-2">Registration End Date</label>
                        <input type="text" 
                               name="registration_end_at" 
                               id="registration_end_at" 
                               value="{{ old('registration_end_at', $event->registration_end_at ? $event->registration_end_at->format('Y-m-d H:i') : '') }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('registration_end_at') border-red-500 @enderror"
                               placeholder="Select date and time">
                        <p class="mt-1 text-sm text-gray-500">When registration closes</p>
                        @error('registration_end_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Target Audience -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Target Audience</h3>
                
                <div class="space-y-4">
                    <!-- Target Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Who can attend this event?</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" 
                                       name="target_type" 
                                       value="all" 
                                       {{ old('target_type', $event->target_type) === 'all' ? 'checked' : '' }}
                                       class="mr-2"
                                       onchange="toggleDepartmentSelect()">
                                <span class="text-sm text-gray-700">All Alumni</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" 
                                       name="target_type" 
                                       value="department" 
                                       {{ old('target_type', $event->target_type) === 'department' ? 'checked' : '' }}
                                       class="mr-2"
                                       onchange="toggleDepartmentSelect()">
                                <span class="text-sm text-gray-700">Specific Department</span>
                            </label>
                        </div>
                    </div>

                    <!-- Department Selection -->
                    <div id="department-select" class="{{ $event->target_type === 'department' ? '' : 'hidden' }}">
                        <label for="target_id" class="block text-sm font-medium text-gray-700 mb-2">Select Department</label>
                        <select name="target_id" 
                                id="target_id" 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Choose Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('target_id', $event->target_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Event Options -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Event Options</h3>
                
                <div class="space-y-4">
                    <!-- Featured Event -->
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="is_featured" 
                               value="1" 
                               {{ old('is_featured', $event->is_featured) ? 'checked' : '' }}
                               class="mr-3 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Featured Event</span>
                            <p class="text-sm text-gray-500">Display prominently on the events page</p>
                        </div>
                    </label>

                    <!-- Requires Approval -->
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="requires_approval" 
                               value="1" 
                               {{ old('requires_approval', $event->requires_approval) ? 'checked' : '' }}
                               class="mr-3 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Require Registration Approval</span>
                            <p class="text-sm text-gray-500">Manually approve each registration</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('events.show', $event) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-sm font-medium">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-save mr-2"></i>Update Event
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleDepartmentSelect() {
    const departmentRadio = document.querySelector('input[name="target_type"][value="department"]');
    const departmentSelect = document.getElementById('department-select');
    
    if (departmentRadio.checked) {
        departmentSelect.classList.remove('hidden');
    } else {
        departmentSelect.classList.add('hidden');
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleDepartmentSelect();
    
    // Initialize Flatpickr for datetime inputs
    flatpickr("#start_at", {
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        time_24hr: false,
        minDate: "today",
        altInput: true,
        altFormat: "F j, Y h:i K"
    });
    
    flatpickr("#end_at", {
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        time_24hr: false,
        minDate: "today",
        altInput: true,
        altFormat: "F j, Y h:i K"
    });
    
    flatpickr("#registration_start_at", {
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        time_24hr: false,
        minDate: "today",
        altInput: true,
        altFormat: "F j, Y h:i K"
    });
    
    flatpickr("#registration_end_at", {
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        time_24hr: false,
        minDate: "today",
        altInput: true,
        altFormat: "F j, Y h:i K"
    });
});
</script>
@endsection
