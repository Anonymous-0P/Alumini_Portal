@extends('layouts.app')

@section('title', 'My Posts')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    <i class="fas fa-file-alt mr-2 text-blue-600"></i> My Posts
                </h1>
                <p class="text-gray-600 mt-2">View all your posts and their approval status</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('posts.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg flex items-center gap-2">
                    <i class="fas fa-globe"></i> All Posts
                </a>
                @if(auth()->user()->isAlumnus() || auth()->user()->isSuperAdmin())
                <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <i class="fas fa-plus"></i> Create Post
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-green-600">Approved</p>
                    <p class="text-2xl font-bold text-green-800">{{ $approvedPosts->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-hourglass-half text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-yellow-600">Pending</p>
                    <p class="text-2xl font-bold text-yellow-800">{{ $pendingPosts->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-red-600">Rejected</p>
                    <p class="text-2xl font-bold text-red-800">{{ $rejectedPosts->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Posts Section -->
    @if($pendingPosts->count() > 0)
    <div class="mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-hourglass-half text-yellow-500 mr-2"></i> Pending Approval
        </h2>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
            <p class="text-yellow-800 text-sm">
                <i class="fas fa-info-circle mr-1"></i>
                These posts are waiting for admin approval. Once approved, they will be visible to all alumni.
            </p>
        </div>
        <div class="space-y-4">
            @foreach($pendingPosts as $post)
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900 text-lg">
                            {{ $post->title ?? 'Untitled Post' }}
                        </h3>
                        <p class="text-gray-600 mt-2 line-clamp-3">{{ Str::limit($post->content, 200) }}</p>
                        
                        @if($post->image_path)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post image" class="h-24 w-auto rounded-lg object-cover">
                        </div>
                        @endif
                        
                        <div class="mt-4 flex items-center text-sm text-gray-500">
                            <i class="fas fa-clock mr-1"></i>
                            Created {{ $post->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-3 py-1 rounded-full">
                        <i class="fas fa-hourglass-half mr-1"></i> Pending
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Approved Posts Section -->
    @if($approvedPosts->count() > 0)
    <div class="mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-2"></i> Approved Posts
        </h2>
        <div class="space-y-4">
            @foreach($approvedPosts as $post)
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900 text-lg">
                            {{ $post->title ?? 'Untitled Post' }}
                        </h3>
                        <p class="text-gray-600 mt-2 line-clamp-3">{{ Str::limit($post->content, 200) }}</p>
                        
                        @if($post->image_path)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post image" class="h-24 w-auto rounded-lg object-cover">
                        </div>
                        @endif
                        
                        <div class="mt-4 flex items-center gap-4 text-sm text-gray-500">
                            <span>
                                <i class="fas fa-check mr-1 text-green-500"></i>
                                Approved {{ $post->approved_at?->diffForHumans() ?? 'N/A' }}
                            </span>
                            @if($post->approvedBy)
                            <span>
                                <i class="fas fa-user-shield mr-1"></i>
                                by {{ $post->approvedBy->name }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">
                            <i class="fas fa-check-circle mr-1"></i> Approved
                        </span>
                        <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                            <i class="fas fa-eye mr-1"></i> View Post
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Rejected Posts Section -->
    @if($rejectedPosts->count() > 0)
    <div class="mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-times-circle text-red-500 mr-2"></i> Rejected Posts
        </h2>
        <div class="space-y-4">
            @foreach($rejectedPosts as $post)
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900 text-lg">
                            {{ $post->title ?? 'Untitled Post' }}
                        </h3>
                        <p class="text-gray-600 mt-2 line-clamp-3">{{ Str::limit($post->content, 200) }}</p>
                        
                        @if($post->image_path)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post image" class="h-24 w-auto rounded-lg object-cover">
                        </div>
                        @endif
                        
                        @if($post->rejected_reason)
                        <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm font-medium text-red-900 mb-1">
                                <i class="fas fa-exclamation-circle mr-1"></i> Rejection Reason:
                            </p>
                            <p class="text-sm text-red-800">{{ $post->rejected_reason }}</p>
                        </div>
                        @endif
                        
                        <div class="mt-4 flex items-center gap-4 text-sm text-gray-500">
                            <span>
                                <i class="fas fa-times mr-1 text-red-500"></i>
                                Rejected {{ $post->rejected_at?->diffForHumans() ?? 'N/A' }}
                            </span>
                            @if($post->approvedBy)
                            <span>
                                <i class="fas fa-user-shield mr-1"></i>
                                by {{ $post->approvedBy->name }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-3 py-1 rounded-full">
                        <i class="fas fa-times-circle mr-1"></i> Rejected
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Empty State -->
    @if($approvedPosts->count() == 0 && $pendingPosts->count() == 0 && $rejectedPosts->count() == 0)
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <i class="fas fa-file-alt text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Posts Yet</h3>
        <p class="text-gray-600 mb-6">You haven't created any posts yet. Start sharing with the alumni community!</p>
        @if(auth()->user()->isAlumnus() || auth()->user()->isSuperAdmin())
        <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg inline-flex items-center gap-2">
            <i class="fas fa-plus"></i> Create Your First Post
        </a>
        @endif
    </div>
    @endif
</div>
@endsection
