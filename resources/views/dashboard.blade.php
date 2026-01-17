@extends('layouts.app')

@section('title', 'Dashboard - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Welcome back, {{ auth()->user()->name }}!</h1>
                <p class="text-blue-100 mt-2">
                    @switch(auth()->user()->role)
                        @case('super_admin')
                            Super Administrator Dashboard
                            @break
                        @case('department_admin')
                            Department Administrator Dashboard
                            @break
                        @case('chapter_admin')
                            Chapter Administrator Dashboard
                            @if(auth()->user()->assigned_city)
                                <span class="ml-2 inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    {{ auth()->user()->assigned_city }}
                                </span>
                            @endif
                            @break
                        @default
                            Alumni Dashboard
                    @endswitch
                </p>
            </div>
            <div class="hidden md:block">
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-calendar text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Upcoming Events</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['upcoming_events'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-users text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Alumni Network</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['alumni_network'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-briefcase text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Job Opportunities</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['job_opportunities'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-newspaper text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Latest News</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['latest_news'] ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content Area -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Recent Events -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Upcoming Events</h2>
                        <a href="/events" class="text-blue-600 hover:text-blue-500 text-sm font-medium">View all</a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentEvents as $event)
                            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-calendar-alt text-blue-600"></i>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="text-sm font-medium text-gray-900">{{ $event->title }}</h3>
                                    <p class="text-sm text-gray-500">
                                        {{ $event->start_at->format('F d, Y') }}
                                        @if($event->location)
                                            • {{ $event->location }}
                                        @endif
                                        @if($event->city)
                                            <span class="inline-flex items-center ml-1">
                                                <i class="fas fa-map-marker-alt text-xs mr-1"></i>{{ $event->city }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                                <div class="ml-4">
                                    @if($event->rsvps->where('user_id', auth()->id())->where('status', 'going')->count() > 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Registered
                                        </span>
                                    @else
                                        <a href="{{ route('events.show', $event) }}" class="inline-flex items-center px-3 py-1 border border-blue-300 text-xs font-medium rounded text-blue-700 bg-white hover:bg-blue-50">
                                            Register
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p class="text-gray-500">No upcoming events found</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Latest Jobs -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Latest Job Opportunities</h2>
                        <a href="/jobs" class="text-blue-600 hover:text-blue-500 text-sm font-medium">View all</a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentJobs as $job)
                            <div class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-sm font-medium text-gray-900">{{ $job->title }}</h3>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $job->job_type_color }}">
                                        {{ ucfirst($job->job_type) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">{{ $job->company }} • {{ $job->location }}</p>
                                <div class="flex justify-between items-center mt-3">
                                    <p class="text-xs text-gray-500">Posted {{ $job->created_at->diffForHumans() }}</p>
                                    <a href="{{ route('jobs.show', $job) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">View Details</a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p class="text-gray-500">No job opportunities found</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <!-- Latest News -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Latest News</h2>
                        <a href="/news" class="text-blue-600 hover:text-blue-500 text-sm font-medium">View all</a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentNews as $news)
                            <article class="border-l-4 border-blue-500 pl-4">
                                <h3 class="text-sm font-medium text-gray-900">{{ $news->title }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit(strip_tags($news->content), 100) }}</p>
                                <p class="text-xs text-gray-500 mt-2">{{ $news->published_at ? $news->published_at->diffForHumans() : $news->created_at->diffForHumans() }}</p>
                            </article>
                        @empty
                            <div class="text-center py-4">
                                <p class="text-gray-500">No news articles found</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <a href="{{ route('profile.show') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-user-edit text-gray-400 mr-3"></i>
                            Update Profile
                        </a>
                        <a href="{{ route('directory.index') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-search text-gray-400 mr-3"></i>
                            Find Alumni
                        </a>
                        <!-- <a href="{{ route('events.create') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-plus text-gray-400 mr-3"></i>
                            Create Event
                        </a> -->
                        <a href="{{ route('jobs.index') }}" class="flex items-center p-3 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-briefcase text-gray-400 mr-3"></i>
                            Browse Jobs
                        </a>
                    </div>
                </div>
            </div>

            <!-- Profile Completion -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Profile Completion</h2>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <div class="flex justify-between text-sm font-medium text-gray-700 mb-2">
                            <span>Profile Progress</span>
                            <span>75%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: 75%"></div>
                        </div>
                    </div>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            Basic Information
                        </div>
                        <div class="flex items-center text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            Contact Details
                        </div>
                        <div class="flex items-center text-yellow-600">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Professional Info
                        </div>
                        <div class="flex items-center text-gray-400">
                            <i class="fas fa-circle mr-2"></i>
                            Profile Picture
                        </div>
                    </div>
                    <a href="/profile" class="mt-4 w-full bg-blue-600 text-white text-center py-2 px-4 rounded-md text-sm font-medium hover:bg-blue-700 block">
                        Complete Profile
                    </a>
                </div>
            </div>

            @if(in_array(auth()->user()->role, ['super_admin', 'department_admin', 'chapter_admin']))
            <!-- Admin Quick Stats -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Admin Overview</h2>
                        @if(auth()->user()->isChapterAdmin() && isset($stats['assigned_city']))
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ $stats['assigned_city'] }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Pending Approvals</span>
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                {{ $stats['pending_approvals'] ?? 0 }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Active Events</span>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                {{ $stats['active_events'] ?? 0 }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Total Users</span>
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                {{ $stats['total_users'] ?? 0 }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Total Alumni</span>
                            <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                {{ $stats['total_alumni'] ?? 0 }}
                            </span>
                        </div>
                    </div>
                    <a href="/admin" class="mt-4 w-full bg-gray-800 text-white text-center py-2 px-4 rounded-md text-sm font-medium hover:bg-gray-700 block">
                        Admin Panel
                    </a>
                </div>
            </div>
            @endif

            <!-- My Posts Section (Alumni Only) -->
            @if(auth()->user()->isAlumnus())
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-pen-fancy mr-2 text-blue-600"></i> My Posts
                        </h2>
                        <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1 rounded">
                            <i class="fas fa-plus mr-1"></i> Create Post
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($myPosts->count() > 0)
                        <div class="space-y-4">
                            @foreach($myPosts as $post)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                    <div class="flex items-start justify-between mb-2">
                                        <div>
                                            <h3 class="font-semibold text-gray-900">{{ $post->title ?? 'Untitled Post' }}</h3>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <i class="fas fa-calendar-alt mr-1"></i>
                                                {{ $post->created_at->format('M d, Y') }}
                                            </p>
                                        </div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                            :class="{
                                                'bg-yellow-100 text-yellow-800': '{{ $post->status }}' === 'pending',
                                                'bg-green-100 text-green-800': '{{ $post->status }}' === 'approved',
                                                'bg-red-100 text-red-800': '{{ $post->status }}' === 'rejected'
                                            }">
                                            <i class="fas mr-1"
                                                :class="{
                                                    'fa-hourglass-half': '{{ $post->status }}' === 'pending',
                                                    'fa-check-circle': '{{ $post->status }}' === 'approved',
                                                    'fa-times-circle': '{{ $post->status }}' === 'rejected'
                                                }"></i>
                                            {{ ucfirst($post->status) }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 line-clamp-2">{{ Str::limit($post->content, 150) }}</p>
                                    <div class="mt-3 flex gap-2">
                                        <a href="{{ route('posts.show', $post->id) }}" class="text-xs text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-eye mr-1"></i> View
                                        </a>
                                        @if($post->status === 'rejected')
                                            <span class="text-xs text-red-600">
                                                <i class="fas fa-info-circle mr-1"></i> Reason: {{ Str::limit($post->rejected_reason, 50) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('posts.index') }}" class="mt-4 w-full bg-gray-100 text-gray-800 text-center py-2 px-4 rounded-md text-sm font-medium hover:bg-gray-200 block">
                            View All My Posts
                        </a>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-600 mb-4">You haven't created any posts yet.</p>
                            <a href="{{ route('posts.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                <i class="fas fa-plus mr-1"></i> Create Your First Post
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pending Posts Status (Alumni Only) -->
            @if($pendingPosts->count() > 0)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-hourglass-half text-yellow-600 mt-1 mr-3"></i>
                    <div>
                        <h3 class="font-semibold text-yellow-900">Pending Approval</h3>
                        <p class="text-sm text-yellow-800 mt-1">
                            You have <strong>{{ $pendingPosts->count() }}</strong> post(s) waiting for admin approval.
                        </p>
                    </div>
                </div>
            </div>
            @endif
            @endif

            <!-- Recent Approved Posts (All Alumni) -->
            @if(auth()->user()->isAlumnus())
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-share-alt mr-2 text-green-600"></i> Recent Posts from Alumni
                        </h2>
                        <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            View All →
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recentApprovedPosts->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentApprovedPosts as $post)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                    <div class="flex items-start gap-3 mb-2">
                                        @if($post->user->profile_picture)
                                            <img src="{{ asset('storage/' . $post->user->profile_picture) }}" alt="{{ $post->user->name }}" class="w-8 h-8 rounded-full object-cover">
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold">
                                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-gray-900">{{ $post->user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $post->approved_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    @if($post->title)
                                        <h3 class="font-semibold text-gray-900 mb-1">{{ $post->title }}</h3>
                                    @endif
                                    <p class="text-sm text-gray-600 line-clamp-2 mb-3">{{ Str::limit($post->content, 150) }}</p>
                                    @if($post->image_path)
                                        <div class="mb-3 rounded overflow-hidden h-32">
                                            <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                    <a href="{{ route('posts.show', $post->id) }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                        <i class="fas fa-arrow-right mr-1"></i> Read More
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('posts.index') }}" class="mt-4 w-full bg-gray-100 text-gray-800 text-center py-2 px-4 rounded-md text-sm font-medium hover:bg-gray-200 block">
                            View All Posts
                        </a>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-600">No approved posts yet. Be the first to share!</p>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
