@extends('layouts.app')

@section('title', 'Admin Panel - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Admin Panel</h1>
        <p class="mt-2 text-gray-600">
            @switch(auth()->user()->role)
                @case('super_admin')
                    Manage all institutions, users, and system settings
                    @break
                @case('department_admin')
                    Manage your department's alumni and events
                    @break
                @case('chapter_admin')
                    Manage your chapter's activities and members
                    @break
                @default
                    Administrative Dashboard
            @endswitch
        </p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-user-clock text-red-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Approvals</p>
                    <p class="text-2xl font-semibold text-gray-900">12</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        @if(auth()->user()->role === 'super_admin')
                            5,234
                        @elseif(auth()->user()->role === 'department_admin')
                            1,456
                        @else
                            234
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-calendar-check text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Events</p>
                    <p class="text-2xl font-semibold text-gray-900">8</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-newspaper text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">News Articles</p>
                    <p class="text-2xl font-semibold text-gray-900">45</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Pending Approvals -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Pending Approvals</h2>
                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">12 pending</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold mr-4">
                                    AK
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Amit Kumar</h3>
                                    <p class="text-sm text-gray-500">Computer Science • Class of 2020 • USN: 1MS20CS001</p>
                                    <p class="text-xs text-gray-400">Registered 2 hours ago</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                    <i class="fas fa-check mr-1"></i> Approve
                                </button>
                                <button class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                    <i class="fas fa-times mr-1"></i> Reject
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white text-sm font-bold mr-4">
                                    PS
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">Priya Sharma</h3>
                                    <p class="text-sm text-gray-500">Electronics & Communication • Class of 2019 • USN: 1MS19EC045</p>
                                    <p class="text-xs text-gray-400">Registered 5 hours ago</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                    <i class="fas fa-check mr-1"></i> Approve
                                </button>
                                <button class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                    <i class="fas fa-times mr-1"></i> Reject
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="/admin/approvals" class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                            View all pending approvals <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Recent Activity</h2>
                </div>
                <div class="p-6">
                    <div class="flow-root">
                        <ul class="-mb-8">
                            <li>
                                <div class="relative pb-8">
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></span>
                                    <div class="relative flex space-x-3">
                                        <div class="h-8 w-8 bg-green-500 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user-plus text-white text-xs"></i>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5">
                                            <p class="text-sm text-gray-500">
                                                <span class="font-medium text-gray-900">John Doe</span> approved registration for 
                                                <span class="font-medium text-gray-900">Sarah Wilson</span>
                                            </p>
                                            <p class="text-xs text-gray-400">2 hours ago</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="relative pb-8">
                                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200"></span>
                                    <div class="relative flex space-x-3">
                                        <div class="h-8 w-8 bg-blue-500 rounded-full flex items-center justify-center">
                                            <i class="fas fa-calendar text-white text-xs"></i>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5">
                                            <p class="text-sm text-gray-500">
                                                New event <span class="font-medium text-gray-900">"Tech Meetup 2024"</span> created
                                            </p>
                                            <p class="text-xs text-gray-400">4 hours ago</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="relative">
                                    <div class="relative flex space-x-3">
                                        <div class="h-8 w-8 bg-purple-500 rounded-full flex items-center justify-center">
                                            <i class="fas fa-newspaper text-white text-xs"></i>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5">
                                            <p class="text-sm text-gray-500">
                                                News article <span class="font-medium text-gray-900">"Alumni Success Story"</span> published
                                            </p>
                                            <p class="text-xs text-gray-400">6 hours ago</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        @if(auth()->user()->role === 'super_admin')
                        <a href="/admin/institutions" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-university text-gray-400 mr-3"></i>
                            Manage Institutions
                        </a>
                        @endif
                        
                        <a href="/admin/users" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-users-cog text-gray-400 mr-3"></i>
                            Manage Users
                        </a>
                        
                        <a href="/admin/events" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-calendar-plus text-gray-400 mr-3"></i>
                            Create Event
                        </a>
                        
                        <a href="/admin/news" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-newspaper text-gray-400 mr-3"></i>
                            Publish News
                        </a>
                        
                        <a href="/admin/reports" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-chart-bar text-gray-400 mr-3"></i>
                            View Reports
                        </a>
                        
                        @if(auth()->user()->role === 'super_admin')
                        <a href="/admin/settings" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-cog text-gray-400 mr-3"></i>
                            System Settings
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">System Status</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Database</span>
                            <span class="flex items-center text-green-600 text-sm">
                                <i class="fas fa-circle mr-1 text-xs"></i> Online
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Email Service</span>
                            <span class="flex items-center text-green-600 text-sm">
                                <i class="fas fa-circle mr-1 text-xs"></i> Active
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Storage</span>
                            <span class="flex items-center text-yellow-600 text-sm">
                                <i class="fas fa-circle mr-1 text-xs"></i> 78% Used
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Last Backup</span>
                            <span class="text-sm text-gray-500">2 hours ago</span>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->role === 'super_admin')
            <!-- Institution Overview -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Institution Overview</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Total Institutions</span>
                            <span class="font-medium">25</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Active This Month</span>
                            <span class="font-medium">23</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">New This Quarter</span>
                            <span class="font-medium text-green-600">3</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
