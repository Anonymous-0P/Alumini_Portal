@extends('layouts.app')

@section('title', $user->name . ' - Profile')

@section('content')
<div class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('directory.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left mr-2"></i> Back to Directory
            </a>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Profile Header Card -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
            <!-- Cover/Banner -->
            <div class="h-32 bg-gradient-to-r from-blue-500 to-blue-600"></div>
            
            <!-- Profile Info -->
            <div class="relative px-6 pb-6">
                <!-- Avatar -->
                <div class="-mt-16 mb-4">
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                             alt="{{ $user->name }}" 
                             class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover">
                    @else
                        <div class="w-32 h-32 rounded-full border-4 border-white shadow-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-4xl font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div class="flex flex-col md:flex-row md:items-start md:justify-between">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
                        
                        @if($user->current_position || $user->current_company)
                            <p class="text-gray-600 mt-1">
                                @if($user->current_position){{ $user->current_position }}@endif
                                @if($user->current_position && $user->current_company) at @endif
                                @if($user->current_company)<span class="font-medium">{{ $user->current_company }}</span>@endif
                            </p>
                        @endif
                        
                        <div class="flex flex-wrap items-center gap-4 mt-3 text-sm text-gray-500">
                            @if($user->location || $user->city)
                                <span class="flex items-center">
                                    <i class="fas fa-map-marker-alt mr-1 text-gray-400"></i>
                                    {{ $user->city ?? $user->location }}
                                </span>
                            @endif
                            
                            @if($user->graduation_year)
                                <span class="flex items-center">
                                    <i class="fas fa-graduation-cap mr-1 text-gray-400"></i>
                                    Class of {{ $user->graduation_year }}
                                </span>
                            @endif
                            
                            @if($user->department)
                                <span class="flex items-center">
                                    <i class="fas fa-building mr-1 text-gray-400"></i>
                                    {{ $user->department->name }}
                                </span>
                            @endif
                        </div>

                        <!-- Tags -->
                        <div class="flex flex-wrap gap-2 mt-4">
                            @if($user->department)
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                    {{ $user->department->code ?? $user->department->name }}
                                </span>
                            @endif
                            @if($user->graduation_year)
                                <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium">
                                    {{ $user->graduation_year }}
                                </span>
                            @endif
                            @if($user->role && $user->role !== 'alumnus')
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-4 md:mt-0 flex gap-2">
                        @if($canEdit)
                            <a href="{{ route('profile.edit-user', $user) }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-edit mr-2"></i> Edit Profile
                            </a>
                        @endif
                        
                        @if($user->linkedin_url)
                            <a href="{{ $user->linkedin_url }}" target="_blank" 
                               class="inline-flex items-center px-4 py-2 bg-[#0077b5] text-white rounded-lg hover:bg-[#006399] transition">
                                <i class="fab fa-linkedin mr-2"></i> LinkedIn
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="md:col-span-1 space-y-6">
                <!-- Contact Information -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-address-card mr-2 text-blue-600"></i> Contact Info
                    </h2>
                    
                    <div class="space-y-3">
                        @if($user->email)
                            <div class="flex items-center text-sm">
                                <i class="fas fa-envelope w-5 text-gray-400"></i>
                                <span class="ml-3 text-gray-700">{{ $user->email }}</span>
                            </div>
                        @endif
                        
                        @if($user->phone)
                            <div class="flex items-center text-sm">
                                <i class="fas fa-phone w-5 text-gray-400"></i>
                                <span class="ml-3 text-gray-700">{{ $user->phone }}</span>
                            </div>
                        @endif
                        
                        @if($user->usn)
                            <div class="flex items-center text-sm">
                                <i class="fas fa-id-card w-5 text-gray-400"></i>
                                <span class="ml-3 text-gray-700">{{ $user->usn }}</span>
                            </div>
                        @endif

                        @if($user->linkedin_url)
                            <div class="flex items-center text-sm">
                                <i class="fab fa-linkedin w-5 text-gray-400"></i>
                                <a href="{{ $user->linkedin_url }}" target="_blank" class="ml-3 text-blue-600 hover:underline">
                                    View LinkedIn Profile
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-bar mr-2 text-blue-600"></i> Profile Stats
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Profile Completion</span>
                            <span class="text-sm font-medium text-gray-900">{{ $stats['profile_completion'] ?? 0 }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $stats['profile_completion'] ?? 0 }}%"></div>
                        </div>
                        
                        <div class="pt-4 border-t border-gray-100">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Member Since</span>
                                <span class="font-medium text-gray-900">{{ $stats['member_since'] ?? 'Unknown' }}</span>
                            </div>
                        </div>

                        @if(isset($stats['posts_count']) && $stats['posts_count'] > 0)
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Posts Shared</span>
                                <span class="font-medium text-gray-900">{{ $stats['posts_count'] }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="md:col-span-2 space-y-6">
                <!-- About Section -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user mr-2 text-blue-600"></i> About
                    </h2>
                    
                    @if($user->bio)
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $user->bio }}</p>
                    @else
                        <p class="text-gray-500 italic">No bio added yet.</p>
                    @endif
                </div>

                <!-- Education & Career -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-briefcase mr-2 text-blue-600"></i> Education & Career
                    </h2>
                    
                    <div class="space-y-4">
                        <!-- Current Position -->
                        @if($user->current_position || $user->current_company)
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-briefcase text-blue-600"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-900">
                                        {{ $user->current_position ?? 'Position not specified' }}
                                    </h3>
                                    @if($user->current_company)
                                        <p class="text-sm text-gray-600">{{ $user->current_company }}</p>
                                    @endif
                                    <p class="text-xs text-gray-500 mt-1">Current</p>
                                </div>
                            </div>
                        @endif

                        <!-- Education -->
                        @if($user->department || $user->graduation_year)
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-graduation-cap text-purple-600"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-900">
                                        {{ $user->department->name ?? 'Department not specified' }}
                                    </h3>
                                    @if($user->institution)
                                        <p class="text-sm text-gray-600">{{ $user->institution->name }}</p>
                                    @endif
                                    @if($user->graduation_year)
                                        <p class="text-xs text-gray-500 mt-1">Class of {{ $user->graduation_year }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(!$user->current_position && !$user->current_company && !$user->department && !$user->graduation_year)
                            <p class="text-gray-500 italic">No education or career information added yet.</p>
                        @endif
                    </div>
                </div>

                <!-- Recent Posts -->
                @if(isset($user->posts) && $user->posts->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-pen-fancy mr-2 text-blue-600"></i> Recent Posts
                        </h2>
                        
                        <div class="space-y-4">
                            @foreach($user->posts as $post)
                                <a href="{{ route('posts.show', $post) }}" class="block p-4 border border-gray-100 rounded-lg hover:bg-gray-50 transition">
                                    <h3 class="font-medium text-gray-900">{{ $post->title ?? 'Untitled Post' }}</h3>
                                    <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ Str::limit($post->content, 150) }}</p>
                                    <p class="text-xs text-gray-500 mt-2">
                                        <i class="fas fa-clock mr-1"></i> {{ $post->created_at->diffForHumans() }}
                                    </p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Admin Section (Super Admin Only) -->
                @if($canEdit)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                        <h2 class="text-lg font-semibold text-yellow-800 mb-4 flex items-center">
                            <i class="fas fa-shield-alt mr-2"></i> Admin Information
                        </h2>
                        
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-yellow-700">User ID:</span>
                                <span class="font-medium text-yellow-900 ml-2">{{ $user->id }}</span>
                            </div>
                            <div>
                                <span class="text-yellow-700">Role:</span>
                                <span class="font-medium text-yellow-900 ml-2">{{ ucfirst(str_replace('_', ' ', $user->role ?? 'alumnus')) }}</span>
                            </div>
                            <div>
                                <span class="text-yellow-700">Status:</span>
                                <span class="font-medium text-yellow-900 ml-2">
                                    @if($user->status === 'approved')
                                        <span class="text-green-600">{{ ucfirst($user->status) }}</span>
                                    @elseif($user->status === 'pending')
                                        <span class="text-yellow-600">{{ ucfirst($user->status) }}</span>
                                    @else
                                        <span class="text-red-600">{{ ucfirst($user->status ?? 'Unknown') }}</span>
                                    @endif
                                </span>
                            </div>
                            <div>
                                <span class="text-yellow-700">Created:</span>
                                <span class="font-medium text-yellow-900 ml-2">{{ $user->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-yellow-200">
                            <a href="{{ route('profile.edit-user', $user) }}" 
                               class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition text-sm">
                                <i class="fas fa-edit mr-2"></i> Edit User Profile
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
