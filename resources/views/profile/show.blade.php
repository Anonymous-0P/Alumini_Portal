@extends('layouts.app')

@section('title', 'My Profile - Alumni Portal')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
            <p class="mt-2 text-gray-600">Manage your personal information and settings</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('profile.edit') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium inline-flex items-center">
                <i class="fas fa-edit mr-2"></i>Edit Profile
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-8 text-center">
                    <div class="w-32 h-32 {{ $user->profile_picture ? '' : 'bg-blue-600' }} rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                        @if($user->profile_picture)
                            <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}" class="w-32 h-32 rounded-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        @endif
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900">{{ $user->name }}</h3>
                    <p class="text-gray-600">{{ $user->email }}</p>
                    @if($user->usn)
                        <p class="text-sm text-gray-500 mt-1">USN: {{ $user->usn }}</p>
                    @endif
                    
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

                    @if($user->bio)
                        <div class="mt-4 text-sm text-gray-600 text-left">
                            <p class="font-medium text-gray-700 mb-2">About</p>
                            <p>{{ $user->bio }}</p>
                        </div>
                    @endif
                </div>

                <!-- Contact Information -->
                <div class="border-t border-gray-200 px-6 py-4">
                    <h4 class="text-sm font-medium text-gray-900 mb-3">Contact Information</h4>
                    <div class="space-y-3">
                        <div class="flex items-center text-sm">
                            <i class="fas fa-envelope text-gray-400 w-5"></i>
                            <span class="ml-3 text-gray-900">{{ $user->email }}</span>
                        </div>
                        @if($user->phone)
                            <div class="flex items-center text-sm">
                                <i class="fas fa-phone text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-900">{{ $user->phone }}</span>
                            </div>
                        @endif
                        @if($user->location)
                            <div class="flex items-center text-sm">
                                <i class="fas fa-map-marker-alt text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-900">{{ $user->location }}</span>
                            </div>
                        @endif
                        @if($user->city)
                            <div class="flex items-center text-sm">
                                <i class="fas fa-city text-gray-400 w-5"></i>
                                <span class="ml-3 text-gray-900">{{ $user->city }}</span>
                            </div>
                        @endif
                        @if($user->linkedin_url)
                            <div class="flex items-center text-sm">
                                <i class="fab fa-linkedin text-gray-400 w-5"></i>
                                <a href="{{ $user->linkedin_url }}" target="_blank" class="ml-3 text-blue-600 hover:text-blue-800">
                                    LinkedIn Profile
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-lg shadow mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">
                        @if($user->isSuperAdmin())
                            System Overview
                        @elseif($user->isDepartmentAdmin())
                            Department Stats
                        @else
                            My Activity
                        @endif
                    </h4>
                </div>
                <div class="px-6 py-4">
                    @if($user->isSuperAdmin())
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ $stats['total_institutions'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Institutions</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">{{ $stats['total_users'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Total Users</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600">{{ $stats['total_events'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Events</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending_approvals'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Pending</div>
                            </div>
                        </div>
                    @elseif($user->isDepartmentAdmin())
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ $stats['department_users'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Dept Users</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending_approvals'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Pending</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">{{ $stats['events_organized'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Events</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600">{{ $stats['total_rsvps'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">RSVPs</div>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">{{ $stats['events_attended'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Attended</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ $stats['events_registered'] ?? 0 }}</div>
                                <div class="text-xs text-gray-500">Registered</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600">{{ $stats['profile_completion'] ?? 0 }}%</div>
                                <div class="text-xs text-gray-500">Complete</div>
                            </div>
                            <div class="text-center">
                                <div class="text-sm font-bold text-gray-600">{{ $stats['member_since'] ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-500">Member Since</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Academic/Professional Information -->
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">
                        @if($user->isSuperAdmin())
                            System Information
                        @else
                            Academic & Professional Information
                        @endif
                    </h4>
                </div>
                <div class="px-6 py-4">
                    @if($user->isSuperAdmin())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">System Role</label>
                                <p class="mt-1 text-sm text-gray-900">Super Administrator</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Access Level</label>
                                <p class="mt-1 text-sm text-gray-900">Full System Access</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Last Login</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->last_login_at ? $user->last_login_at->format('M j, Y g:i A') : 'Never' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Account Created</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('M j, Y') }}</p>
                            </div>
                        </div>
                    @else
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
                                <label class="block text-sm font-medium text-gray-500">Current Company</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->current_company ?? 'Not specified' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Current Position</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->current_position ?? 'Not specified' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Institution</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->institution->name ?? 'Not specified' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Member Since</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->created_at->format('F j, Y') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity / Events -->
            @if(!$user->isSuperAdmin() && $user->rsvps && $user->rsvps->count() > 0)
            <div class="bg-white rounded-lg shadow mb-6">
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

            <!-- Profile Completion (for Alumni) -->
            @if(!$user->isSuperAdmin() && !$user->isDepartmentAdmin())
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">Profile Completion</h4>
                </div>
                <div class="px-6 py-4">
                    <div class="mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Profile Completion</span>
                            <span class="font-medium">{{ $stats['profile_completion'] }}%</span>
                        </div>
                        <div class="mt-2 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $stats['profile_completion'] }}%"></div>
                        </div>
                    </div>
                    
                    @if($stats['profile_completion'] < 100)
                        <div class="text-sm text-gray-600">
                            <p class="mb-2">Complete your profile to:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>Connect with more alumni</li>
                                <li>Get better event recommendations</li>
                                <li>Improve your visibility in the directory</li>
                            </ul>
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center mt-3 text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit mr-1"></i>Complete Profile
                            </a>
                        </div>
                    @else
                        <div class="text-sm text-green-600">
                            <i class="fas fa-check-circle mr-1"></i>Your profile is complete!
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- System Management (for Super Admin) -->
            @if($user->isSuperAdmin())
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-medium text-gray-900">System Management</h4>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('admin.super.index') }}" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-tachometer-alt text-blue-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Super Admin Dashboard</p>
                                <p class="text-xs text-gray-500">System overview and management</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-users text-green-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">User Management</p>
                                <p class="text-xs text-gray-500">Manage all system users</p>
                            </div>
                        </a>
                        <a href="{{ route('admin.institutions.index') }}" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-university text-purple-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Institutions</p>
                                <p class="text-xs text-gray-500">Manage institutions</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-cog text-gray-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">System Settings</p>
                                <p class="text-xs text-gray-500">Configure system settings</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
