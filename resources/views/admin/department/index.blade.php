@extends('layouts.app')

@section('title', 'Department Admin Panel - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Department Admin Panel</h1>
            <p class="mt-2 text-gray-600">{{ $department->name }} Department</p>
        </div>
        <div class="flex space-x-3">
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-download mr-2"></i>Export Report
            </button>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-plus mr-2"></i>Add Alumni
            </button>
        </div>
    </div>

    <!-- Department Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-graduation-cap text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Alumni</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_alumni'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-user-clock text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Approvals</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending_approvals'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-calendar-alt text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Upcoming Events</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['upcoming_events'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-briefcase text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Job Postings</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['department_events'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Pending Approvals -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Pending Alumni Approvals</h3>
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $stats['pending_approvals'] }} pending</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($pendingApprovals as $user)
                        <!-- Pending Alumni -->
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg bg-yellow-50">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $user->name }}</h4>
                                    <p class="text-sm text-gray-500">USN: {{ $user->usn }} • Class of {{ $user->graduation_year }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <!-- Department admins can only view and edit users, not approve/reject -->
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <a href="{{ route('admin.users.show', $user->id) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <p class="text-gray-500">No pending approvals found.</p>
                        </div>
                        @endforelse
                    </div>

                    @if($stats['pending_approvals'] > 0)
                    <div class="mt-4 text-center">
                        <a href="{{ route('admin.department.alumni', ['status' => 'pending']) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                            View All Pending Approvals ({{ $stats['pending_approvals'] }})
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Department Events -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Department Events</h3>
                        <a href="{{ route('admin.events.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                            <i class="fas fa-plus mr-1"></i>Create Event
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentEvents as $event)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-12 h-12 {{ $event->start_at >= now() ? 'bg-green-100' : 'bg-gray-100' }} rounded-lg flex items-center justify-center">
                                    <i class="fas fa-calendar-alt {{ $event->start_at >= now() ? 'text-green-600' : 'text-gray-600' }}"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $event->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ $event->start_at->format('F d, Y') }} • {{ $event->start_at->format('g:i A') }}</p>
                                    <div class="flex items-center mt-1">
                                        @if($event->start_at >= now())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-circle mr-1 text-xs"></i>Upcoming
                                        </span>
                                        @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="fas fa-check-circle mr-1 text-xs"></i>Completed
                                        </span>
                                        @endif
                                        <span class="ml-2 text-xs text-gray-500">{{ $event->rsvps->count() }} registered</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.events.edit', $event->id) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.department.event.attendees', $event->id) }}" class="text-green-600 hover:text-green-900">
                                    <i class="fas fa-users"></i>
                                </a>
                                <a href="{{ route('events.show', $event->id) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <p class="text-gray-500">No events found for this department.</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('admin.department.events') }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                            View All Events
                        </a>
                    </div>
                </div>
            </div>

            <!-- Alumni by Batch -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Alumni by Graduation Year</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">2023</span>
                            <div class="flex items-center">
                                <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: 85%"></div>
                                </div>
                                <span class="text-sm text-gray-600">156 alumni</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">2022</span>
                            <div class="flex items-center">
                                <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: 92%"></div>
                                </div>
                                <span class="text-sm text-gray-600">168 alumni</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">2021</span>
                            <div class="flex items-center">
                                <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: 78%"></div>
                                </div>
                                <span class="text-sm text-gray-600">142 alumni</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">2020</span>
                            <div class="flex items-center">
                                <div class="w-32 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: 88%"></div>
                                </div>
                                <span class="text-sm text-gray-600">161 alumni</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <button class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-users text-blue-600 mr-3"></i>
                            <span class="text-sm font-medium">Manage Alumni</span>
                        </button>
                        <button class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-calendar-plus text-green-600 mr-3"></i>
                            <span class="text-sm font-medium">Create Event</span>
                        </button>
                        <button class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-newspaper text-purple-600 mr-3"></i>
                            <span class="text-sm font-medium">Post News</span>
                        </button>
                        <button class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-briefcase text-yellow-600 mr-3"></i>
                            <span class="text-sm font-medium">Job Postings</span>
                        </button>
                        <button class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-chart-bar text-red-600 mr-3"></i>
                            <span class="text-sm font-medium">View Reports</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Department Stats -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Department Statistics</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Active Alumni</span>
                            <span class="text-sm font-semibold text-gray-900">2,298</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Chapter Admins</span>
                            <span class="text-sm font-semibold text-gray-900">12</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Events This Year</span>
                            <span class="text-sm font-semibold text-gray-900">18</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Job Placements</span>
                            <span class="text-sm font-semibold text-gray-900">156</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Mentorship Pairs</span>
                            <span class="text-sm font-semibold text-gray-900">89</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm text-gray-900">New alumni registration</p>
                                <p class="text-xs text-gray-500">Amit Kumar - 2 hours ago</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm text-gray-900">Event registration opened</p>
                                <p class="text-xs text-gray-500">Alumni Meet 2024 - 4 hours ago</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-purple-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm text-gray-900">Job posting approved</p>
                                <p class="text-xs text-gray-500">Software Engineer at TechCorp - 1 day ago</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2 mr-3"></div>
                            <div>
                                <p class="text-sm text-gray-900">Chapter admin promoted</p>
                                <p class="text-xs text-gray-500">Priya Sharma - 2 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
