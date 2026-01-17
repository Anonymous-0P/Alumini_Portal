@extends('layouts.app')

@section('title', 'Super Admin Panel - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Super Admin Panel</h1>
            <p class="mt-2 text-gray-600">System-wide administration and management</p>
        </div>
        
    </div>

    <!-- System Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-university text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Institutions</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ \App\Models\Institution::count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-users text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ \App\Models\User::count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-calendar text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Events</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $totalEvents }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-briefcase text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Jobs</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $totalJobs }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Institution Management -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Institution Management</h3>
                        <a href="{{ route('admin.institutions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                            <i class="fas fa-plus mr-1"></i>Add Institution
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($institutions as $institution)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr($institution->name, 0, 3)) }}
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $institution->name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $institution->subdomain }}.alumni-portal.com</p>
                                        <div class="flex items-center mt-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-circle mr-1 text-xs"></i>Active
                                            </span>
                                            <span class="ml-2 text-xs text-gray-500">{{ $institution->users->count() }} users</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.institutions.edit', $institution) }}" class="text-blue-600 hover:text-blue-900" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.institutions.show', $institution) }}" class="text-green-600 hover:text-green-900" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.institutions.destroy', $institution) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this institution?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-university text-gray-400 text-xl"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No institutions found</h3>
                                <p class="text-gray-500 mb-4">Get started by creating your first institution.</p>
                                <a href="{{ route('admin.institutions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    <i class="fas fa-plus mr-2"></i>Add Institution
                                </a>
                            </div>
                        @endforelse
                    </div>

                    @if($institutions->count() > 0)
                    <div class="mt-4 text-center">
                        <a href="{{ route('admin.institutions.index') }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                            View All Institutions ({{ $totalInstitutions }})
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- System Status & Quick Actions -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('admin.institutions.index') }}" class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-university text-blue-600 mr-3"></i>
                            <span class="text-sm font-medium">Manage Institutions</span>
                        </a>
                        <a href="{{ route('admin.institutions.create') }}" class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-plus text-green-600 mr-3"></i>
                            <span class="text-sm font-medium">Add New Institution</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-users text-purple-600 mr-3"></i>
                            <span class="text-sm font-medium">Manage Global Users</span>
                        </a>
                        <a href="{{ route('admin.settings.security') }}" class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-shield-alt text-yellow-600 mr-3"></i>
                            <span class="text-sm font-medium">Security Settings</span>
                        </a>
                        <a href="{{ route('admin.analytics') }}" class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-chart-bar text-indigo-600 mr-3"></i>
                            <span class="text-sm font-medium">System Analytics</span>
                        </a>
                        <a href="{{ route('admin.jobs.pending') }}" class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-briefcase text-orange-600 mr-3"></i>
                                <span class="text-sm font-medium">Pending Job Approvals</span>
                            </div>
                            @php $pendingJobsCount = \App\Models\Job::where('institution_id', app('current_institution'))->pending()->count(); @endphp
                            @if($pendingJobsCount > 0)
                            <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2 py-1 rounded-full">{{ $pendingJobsCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.posts.index') }}" class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-file-alt text-pink-600 mr-3"></i>
                                <span class="text-sm font-medium">Pending Post Approvals</span>
                            </div>
                            @php $pendingPostsCount = \App\Models\Post::where('institution_id', app('current_institution'))->pending()->count(); @endphp
                            @if($pendingPostsCount > 0)
                            <span class="bg-pink-100 text-pink-800 text-xs font-medium px-2 py-1 rounded-full">{{ $pendingPostsCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- System Analytics -->
    <div class="mt-8">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">System Analytics</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- User Growth Chart Placeholder -->
                    <div class="bg-gray-50 rounded-lg p-6 text-center">
                        <i class="fas fa-chart-line text-4xl text-gray-400 mb-4"></i>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">User Growth</h4>
                        <p class="text-sm text-gray-600">Monthly user registration trends across all institutions</p>
                    </div>

                    <!-- Institution Performance -->
                    <div class="bg-gray-50 rounded-lg p-6 text-center">
                        <i class="fas fa-university text-4xl text-gray-400 mb-4"></i>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Institution Performance</h4>
                        <p class="text-sm text-gray-600">Engagement metrics and activity levels by institution</p>
                    </div>

                    <!-- System Usage -->
                    <div class="bg-gray-50 rounded-lg p-6 text-center">
                        <i class="fas fa-server text-4xl text-gray-400 mb-4"></i>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">System Usage</h4>
                        <p class="text-sm text-gray-600">Resource utilization and performance metrics</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
