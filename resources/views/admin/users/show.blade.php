@extends('layouts.app')

@section('title', $user->name . ' - User Profile - Alumni Portal')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
            <p class="mt-2 text-gray-600">User Profile Details</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Users
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-edit mr-2"></i>Edit User
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-8 text-center">
                    <div class="w-24 h-24 {{ $user->profile_picture ? '' : 'bg-blue-600' }} rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
                        @if($user->profile_picture)
                            <img src="{{ $user->profile_picture }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full">
                        @else
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        @endif
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h3>
                    <p class="text-gray-600">{{ $user->email }}</p>
                    @if($user->usn)
                        <p class="text-sm text-gray-500 mt-1">USN: {{ $user->usn }}</p>
                    @endif
                    
                    <div class="mt-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            @if($user->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($user->status === 'approved') bg-green-100 text-green-800
                            @elseif($user->status === 'rejected') bg-red-100 text-red-800
                            @elseif($user->status === 'suspended') bg-gray-100 text-gray-800
                            @endif">
                            @if($user->status === 'pending')
                                <i class="fas fa-clock mr-1"></i> Pending Approval
                            @elseif($user->status === 'approved')
                                <i class="fas fa-check-circle mr-1"></i> Active
                            @elseif($user->status === 'rejected')
                                <i class="fas fa-times-circle mr-1"></i> Rejected
                            @elseif($user->status === 'suspended')
                                <i class="fas fa-ban mr-1"></i> Suspended
                            @endif
                        </span>
                    </div>

                    <div class="mt-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            @if($user->role === 'super_admin') bg-red-100 text-red-800
                            @elseif($user->role === 'department_admin') bg-purple-100 text-purple-800
                            @elseif($user->role === 'chapter_admin') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                        </span>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="border-t border-gray-200 px-6 py-4">
                    <div class="flex space-x-2">
                        @if($user->status === 'pending')
                            <button onclick="approveUser({{ $user->id }})" 
                                    class="flex-1 bg-green-600 text-white px-3 py-2 rounded text-sm hover:bg-green-700">
                                <i class="fas fa-check mr-1"></i> Approve
                            </button>
                            <button onclick="rejectUser({{ $user->id }})" 
                                    class="flex-1 bg-red-600 text-white px-3 py-2 rounded text-sm hover:bg-red-700">
                                <i class="fas fa-times mr-1"></i> Reject
                            </button>
                        @elseif($user->status === 'suspended')
                            <button onclick="unsuspendUser({{ $user->id }})" 
                                    class="w-full bg-green-600 text-white px-3 py-2 rounded text-sm hover:bg-green-700">
                                <i class="fas fa-check-circle mr-1"></i> Unsuspend
                            </button>
                        @elseif($user->status === 'approved')
                            <button onclick="suspendUser({{ $user->id }})" 
                                    class="w-full bg-red-600 text-white px-3 py-2 rounded text-sm hover:bg-red-700">
                                <i class="fas fa-ban mr-1"></i> Suspend
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-lg shadow mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Contact Information</h4>
                </div>
                <div class="px-6 py-4 space-y-3">
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-gray-400 w-5"></i>
                        <span class="ml-3 text-sm text-gray-900">{{ $user->email }}</span>
                    </div>
                    @if($user->phone)
                        <div class="flex items-center">
                            <i class="fas fa-phone text-gray-400 w-5"></i>
                            <span class="ml-3 text-sm text-gray-900">{{ $user->phone }}</span>
                        </div>
                    @endif
                    @if($user->location)
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-gray-400 w-5"></i>
                            <span class="ml-3 text-sm text-gray-900">{{ $user->location }}</span>
                        </div>
                    @endif
                    @if($user->linkedin_url)
                        <div class="flex items-center">
                            <i class="fab fa-linkedin text-gray-400 w-5"></i>
                            <a href="{{ $user->linkedin_url }}" target="_blank" class="ml-3 text-sm text-blue-600 hover:text-blue-800">
                                View LinkedIn Profile
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Academic Information -->
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Academic Information</h4>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Department</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->department->name ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Graduation Year</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->graduation_year ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">USN</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->usn ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Institution</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->institution->name ?? 'Not specified' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Professional Information</h4>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Current Company</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->current_company ?? 'Not specified' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Current Position</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->current_position ?? 'Not specified' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Account Information</h4>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Member Since</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('F j, Y') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Last Login</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->last_login_at ? $user->last_login_at->format('F j, Y g:i A') : 'Never' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email Verified</label>
                            <p class="mt-1 text-sm text-gray-900">
                                @if($user->email_verified_at)
                                    <span class="text-green-600"><i class="fas fa-check-circle mr-1"></i>Verified</span>
                                @else
                                    <span class="text-red-600"><i class="fas fa-times-circle mr-1"></i>Not Verified</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Profile Updated</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->updated_at->format('F j, Y g:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            @if($user->rsvps && $user->rsvps->count() > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Recent Event Activity</h4>
                </div>
                <div class="px-6 py-4">
                    <div class="space-y-4">
                        @foreach($user->rsvps->take(5) as $rsvp)
                            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $rsvp->event->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $rsvp->created_at->format('M j, Y') }}</p>
                                </div>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    @if($rsvp->status === 'confirmed') bg-green-100 text-green-800
                                    @elseif($rsvp->status === 'attended') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($rsvp->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// User action functions
function approveUser(userId) {
    if (confirm('Are you sure you want to approve this user?')) {
        performUserAction(userId, 'approve');
    }
}

function rejectUser(userId) {
    if (confirm('Are you sure you want to reject this user?')) {
        performUserAction(userId, 'reject');
    }
}

function suspendUser(userId) {
    if (confirm('Are you sure you want to suspend this user?')) {
        performUserAction(userId, 'toggle-suspension');
    }
}

function unsuspendUser(userId) {
    if (confirm('Are you sure you want to unsuspend this user?')) {
        performUserAction(userId, 'toggle-suspension');
    }
}

function performUserAction(userId, action) {
    const url = `{{ route('admin.users.index') }}/${userId}/${action}`;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            // Reload page to reflect changes
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error performing action:', error);
        showNotification('An error occurred. Please try again.', 'error');
    });
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg max-w-sm ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        'bg-blue-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${
                type === 'success' ? 'fa-check-circle' :
                type === 'error' ? 'fa-exclamation-circle' :
                'fa-info-circle'
            } mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}
</script>
@endpush
