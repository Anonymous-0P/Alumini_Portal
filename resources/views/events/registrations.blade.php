@extends('layouts.app')

@section('title', 'Event Registrations - ' . $event->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-3 mb-4">
            <a href="{{ route('events.show', $event) }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Event Registrations</h1>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <h2 class="text-xl font-semibold text-gray-900 mb-2">{{ $event->title }}</h2>
            <p class="text-gray-600">{{ $event->event_type }} • {{ $event->location }}</p>
            <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                <span><i class="fas fa-users mr-1"></i>{{ $registrations->count() }} Registrations</span>
                <span><i class="fas fa-calendar mr-1"></i>{{ $event->start_at->format('M d, Y g:i A') }}</span>
                @if($event->end_at)
                <span><i class="fas fa-clock mr-1"></i>{{ $event->start_at->diffInHours($event->end_at) }}h duration</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        @php
            $statusCounts = $registrations->groupBy('status')->map->count();
            $volunteerCount = $registrations->where('is_volunteer', true)->count();
        @endphp
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Going</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $statusCounts->get('going', 0) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Pending</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $statusCounts->get('pending', 0) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times text-red-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Rejected</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $statusCounts->get('rejected', 0) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-hands-helping text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Volunteers</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $volunteerCount }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Total</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $registrations->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Filter Registrations</h3>
        </div>
        <div class="p-4">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-64">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           placeholder="Search by name, email, or USN..."
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Statuses</option>
                        <option value="going" {{ request('status') == 'going' ? 'selected' : '' }}>Going</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Registrations List -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Registrations ({{ $registrations->count() }})</h3>
        </div>

        @forelse($registrations as $registration)
        <div class="border-b border-gray-200 last:border-b-0">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <!-- User Info -->
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-sm font-bold text-blue-600">
                                    {{ strtoupper(substr($registration->user->name, 0, 2)) }}
                                </span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">{{ $registration->user->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $registration->user->email }}</p>
                                @if($registration->user->usn)
                                <p class="text-xs text-gray-500">USN: {{ $registration->user->usn }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Registration Details -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <span class="text-sm font-medium text-gray-500">Registered:</span>
                                <span class="text-sm text-gray-900">{{ $registration->created_at->diffForHumans() }}</span>
                            </div>
                            @if($registration->user->graduation_year)
                            <div>
                                <span class="text-sm font-medium text-gray-500">Class of:</span>
                                <span class="text-sm text-gray-900">{{ $registration->user->graduation_year }}</span>
                            </div>
                            @endif
                            @if($registration->user->current_company)
                            <div>
                                <span class="text-sm font-medium text-gray-500">Company:</span>
                                <span class="text-sm text-gray-900">{{ $registration->user->current_company }}</span>
                            </div>
                            @endif
                        </div>

                        <!-- Volunteer Badge -->
                        @if($registration->is_volunteer)
                        <div class="mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-hands-helping mr-1"></i>
                                Volunteer
                            </span>
                        </div>
                        @endif

                        <!-- Additional Info -->
                        @if($registration->user->current_position)
                        <div class="mb-4">
                            <span class="text-sm font-medium text-gray-500">Position:</span>
                            <span class="text-sm text-gray-900">{{ $registration->user->current_position }}</span>
                        </div>
                        @endif

                        @if($registration->user->phone)
                        <div class="mb-4">
                            <span class="text-sm font-medium text-gray-500">Phone:</span>
                            <span class="text-sm text-gray-900">{{ $registration->user->phone }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Status and Actions -->
                    <div class="ml-6 flex flex-col items-end space-y-3">
                        <!-- Current Status -->
                        @php
                            $statusColors = [
                                'going' => 'bg-green-100 text-green-800',
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'rejected' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$registration->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($registration->status) }}
                        </span>

                        <!-- Status Update Form -->
                        @if(Auth::user()->isSuperAdmin() || Auth::user()->isDepartmentAdmin())
                        <div class="bg-gray-50 rounded-lg p-3 w-48">
                            <form class="status-update-form" data-registration-id="{{ $registration->id }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Update Status</label>
                                    <select name="status" class="block w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="pending" {{ $registration->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="going" {{ $registration->status == 'going' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ $registration->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                                    Update Status
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="p-12 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-users text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No registrations yet</h3>
            <p class="text-gray-500">Registrations will appear here once users start signing up for this event.</p>
        </div>
        @endforelse
    </div>

    <!-- Export Options -->
    @if($registrations->count() > 0)
    <div class="mt-6 flex justify-end space-x-3">
        <a href="{{ route('events.registrations', $event) }}?export=csv" 
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            <i class="fas fa-download mr-2"></i>Export CSV
        </a>
        <a href="{{ route('events.registrations', $event) }}?export=pdf" 
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            <i class="fas fa-file-pdf mr-2"></i>Export PDF
        </a>
    </div>
    @endif
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        <span class="text-gray-700">Updating status...</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.status-update-form');
    const loadingOverlay = document.getElementById('loading-overlay');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const registrationId = form.dataset.registrationId;
            const formData = new FormData(form);
            
            loadingOverlay.classList.remove('hidden');
            loadingOverlay.classList.add('flex');

            fetch(`{{ route('events.update-registration', [$event, ':id']) }}`.replace(':id', registrationId), {
                method: 'PATCH',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    return response.json ? response.json() : { success: true };
                }
                throw new Error('Network response was not ok');
            })
            .then(data => {
                loadingOverlay.classList.add('hidden');
                loadingOverlay.classList.remove('flex');
                
                toastr.success('Registration status updated successfully');
                // Reload the page to show updated status
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            })
            .catch(error => {
                loadingOverlay.classList.add('hidden');
                loadingOverlay.classList.remove('flex');
                console.error('Error:', error);
                toastr.error('An error occurred while updating the status');
            });
        });
    });
});
</script>
@endpush
