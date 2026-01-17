@extends('layouts.app')

@section('title', $institution->name . ' - Institution Details')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.institutions.index') }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                @if($institution->brand_logo)
                    <img src="{{ $institution->logo_url }}" alt="{{ $institution->name }} Logo" class="w-14 h-14 object-contain rounded-lg">
                @else
                    {{ strtoupper(substr($institution->name, 0, 3)) }}
                @endif
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $institution->name }}</h1>
                <p class="text-gray-600">{{ $institution->subdomain }}.alumni-portal.com</p>
            </div>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.institutions.edit', $institution) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-edit mr-2"></i>Edit Institution
            </a>
            <form action="{{ route('admin.institutions.destroy', $institution) }}" method="POST" class="inline" 
                  onsubmit="return confirm('Are you sure you want to delete this institution? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-trash mr-2"></i>Delete Institution
                </button>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_users'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-building text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Departments</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_departments'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Approvals</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending_approvals'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-calendar text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Events</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['active_events'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Institution Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Institution Details</h3>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Institution Name</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $institution->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Subdomain</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $institution->subdomain }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Full URL</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <a href="http://{{ $institution->subdomain }}.alumni-portal.com" target="_blank" class="text-blue-600 hover:text-blue-800">
                                    {{ $institution->subdomain }}.alumni-portal.com
                                    <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Created Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $institution->created_at->format('M d, Y \a\t g:i A') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $institution->updated_at->format('M d, Y \a\t g:i A') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-circle mr-1 text-xs"></i>Active
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Brand Configuration -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Brand Configuration</h3>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Primary Color</dt>
                            <dd class="mt-1 flex items-center space-x-2">
                                <div class="w-6 h-6 rounded border border-gray-300" style="background-color: {{ $institution->brand_color_primary ?? '#1d4ed8' }}"></div>
                                <span class="text-sm text-gray-900">{{ $institution->brand_color_primary ?? '#1d4ed8' }}</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Accent Color</dt>
                            <dd class="mt-1 flex items-center space-x-2">
                                <div class="w-6 h-6 rounded border border-gray-300" style="background-color: {{ $institution->brand_color_accent ?? '#9333ea' }}"></div>
                                <span class="text-sm text-gray-900">{{ $institution->brand_color_accent ?? '#9333ea' }}</span>
                            </dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Brand Logo</dt>
                            <dd class="mt-1">
                                @if($institution->brand_logo)
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $institution->logo_url }}" alt="Institution Logo" class="w-12 h-12 object-contain border border-gray-300 rounded">
                                        <a href="{{ $institution->logo_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                            View Logo <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                                        </a>
                                    </div>
                                @else
                                    <span class="text-sm text-gray-500">No logo configured</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- SMTP Configuration -->
            @if($institution->smtp_settings)
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Email Configuration</h3>
                </div>
                <div class="p-6">
                    <div class="bg-gray-50 rounded-md p-4">
                        <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($institution->smtp_settings, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Recent Activity & Quick Actions -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('admin.institutions.edit', $institution) }}" class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-edit text-blue-600 mr-3"></i>
                            <span class="text-sm font-medium">Edit Institution</span>
                        </a>
                        <button class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-users text-green-600 mr-3"></i>
                            <span class="text-sm font-medium">Manage Users</span>
                        </button>
                        <button class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-building text-purple-600 mr-3"></i>
                            <span class="text-sm font-medium">Manage Departments</span>
                        </button>
                        <button class="w-full text-left px-4 py-3 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center">
                            <i class="fas fa-chart-bar text-indigo-600 mr-3"></i>
                            <span class="text-sm font-medium">View Analytics</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Recent Users</h3>
                </div>
                <div class="p-6">
                    @if($institution->users->count() > 0)
                        <div class="space-y-3">
                            @foreach($institution->users()->latest()->limit(5)->get() as $user)
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                        <span class="text-xs font-medium text-gray-700">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $user->role }} • {{ $user->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium 
                                        {{ $user->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        @if($institution->users->count() > 5)
                            <div class="mt-4 text-center">
                                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    View All Users ({{ $institution->users->count() }})
                                </button>
                            </div>
                        @endif
                    @else
                        <p class="text-sm text-gray-500">No users registered yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
