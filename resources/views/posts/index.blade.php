@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
<div class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-3xl mx-auto px-4">
        <!-- Header with Navigation -->
        <div class="mb-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-rss mr-3 text-blue-600"></i> Alumni Feed
                        </h1>
                        <p class="text-gray-500 text-sm mt-1">Latest updates from the alumni community</p>
                    </div>
                    <div class="flex gap-2">
                        @if(auth()->check())
                            <a href="{{ route('posts.my-posts') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition flex items-center gap-2 text-sm">
                                <i class="fas fa-user"></i> My Posts
                            </a>
                        @endif
                        @if(auth()->check() && (auth()->user()->isAlumnus() || auth()->user()->isSuperAdmin()))
                            <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition flex items-center gap-2 text-sm">
                                <i class="fas fa-plus"></i> New Post
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Posts Feed -->
        @if($posts->count() > 0)
            <div class="space-y-4">
                @foreach($posts as $post)
                    <article class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                        <!-- Post Header -->
                        <div class="p-4 pb-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <!-- User Avatar -->
                                    @if($post->user->profile_picture)
                                        <img src="{{ asset('storage/' . $post->user->profile_picture) }}" 
                                             alt="{{ $post->user->name }}" 
                                             class="w-11 h-11 rounded-full object-cover ring-2 ring-gray-100">
                                    @else
                                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-semibold text-lg ring-2 ring-gray-100">
                                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    
                                    <!-- User Info -->
                                    <div>
                                        <h3 class="font-semibold text-gray-900 text-sm hover:text-blue-600 cursor-pointer">
                                            {{ $post->user->name }}
                                        </h3>
                                        <div class="flex items-center gap-2 text-xs text-gray-500">
                                            <span>
                                                @if($post->user->current_position)
                                                    {{ $post->user->current_position }}
                                                @else
                                                    Alumni Member
                                                @endif
                                            </span>
                                            <span class="text-gray-300">•</span>
                                            <span>{{ $post->approved_at ? $post->approved_at->diffForHumans() : $post->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- More Options -->
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="p-2 hover:bg-gray-100 rounded-full transition text-gray-400 hover:text-gray-600">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div x-show="open" @click.away="open = false" 
                                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-10">
                                        <a href="{{ route('posts.show', $post->id) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            <i class="fas fa-eye mr-2 text-gray-400"></i> View Post
                                        </a>
                                        @if(auth()->check() && (auth()->user()->id === $post->user_id || auth()->user()->isSuperAdmin()))
                                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" 
                                                  onsubmit="return confirm('Are you sure you want to delete this post?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                    <i class="fas fa-trash mr-2"></i> Delete Post
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Post Content -->
                        <div class="px-4 pb-3">
                            @if($post->title)
                                <h2 class="text-lg font-bold text-gray-900 mb-2">{{ $post->title }}</h2>
                            @endif
                            
                            <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-line">{{ Str::limit($post->content, 300) }}</p>
                            
                            @if(strlen($post->content) > 300)
                                <a href="{{ route('posts.show', $post->id) }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium mt-1 inline-block">
                                    See more
                                </a>
                            @endif
                        </div>

                        <!-- Post Image -->
                        @if($post->image_path)
                            <a href="{{ route('posts.show', $post->id) }}" class="block">
                                <div class="relative bg-gray-100">
                                    @if(file_exists(storage_path('app/public/' . $post->image_path)))
                                        <img src="{{ asset('storage/' . $post->image_path) }}" 
                                             alt="Post image" 
                                             class="w-full max-h-[400px] object-cover">
                                    @else
                                        <div class="h-48 flex items-center justify-center text-gray-400">
                                            <i class="fas fa-image text-4xl"></i>
                                        </div>
                                    @endif
                                </div>
                            </a>
                        @endif

                        <!-- Post Stats -->
                        @php
                            $likesCount = $post->likes()->count();
                            $commentsCount = $post->allComments()->count();
                            $isLiked = auth()->check() ? $post->isLikedBy(auth()->user()) : false;
                        @endphp
                        @if($likesCount > 0 || $commentsCount > 0)
                        <div class="px-4 py-2 flex items-center justify-between text-sm text-gray-500">
                            @if($likesCount > 0)
                            <div class="flex items-center gap-1">
                                <span class="flex items-center justify-center w-5 h-5 bg-red-500 rounded-full">
                                    <i class="fas fa-heart text-white text-[10px]"></i>
                                </span>
                                <span>{{ $likesCount }} {{ Str::plural('like', $likesCount) }}</span>
                            </div>
                            @else
                            <div></div>
                            @endif
                            @if($commentsCount > 0)
                            <a href="{{ route('posts.show', $post->id) }}" class="hover:underline">
                                {{ $commentsCount }} {{ Str::plural('comment', $commentsCount) }}
                            </a>
                            @endif
                        </div>
                        @endif

                        <!-- Post Actions -->
                        <div class="px-4 py-2 border-t border-gray-100" x-data="{ showCommentBox: false }">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1">
                                    @auth
                                    <button onclick="toggleLike({{ $post->id }}, this)" 
                                            class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-100 transition {{ $isLiked ? 'text-red-500' : 'text-gray-600 hover:text-red-500' }}"
                                            data-liked="{{ $isLiked ? 'true' : 'false' }}">
                                        <i class="{{ $isLiked ? 'fas' : 'far' }} fa-heart text-lg"></i>
                                        <span class="text-sm font-medium">{{ $isLiked ? 'Liked' : 'Like' }}</span>
                                    </button>
                                    <button @click="showCommentBox = !showCommentBox" 
                                            class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-100 transition text-gray-600 hover:text-blue-500">
                                        <i class="far fa-comment text-lg"></i>
                                        <span class="text-sm font-medium">Comment</span>
                                    </button>
                                    @else
                                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-100 transition text-gray-600">
                                        <i class="far fa-heart text-lg"></i>
                                        <span class="text-sm font-medium">Like</span>
                                    </a>
                                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-100 transition text-gray-600">
                                        <i class="far fa-comment text-lg"></i>
                                        <span class="text-sm font-medium">Comment</span>
                                    </a>
                                    @endauth
                                </div>
                                <a href="{{ route('posts.show', $post->id) }}" 
                                   class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center gap-1">
                                    View all <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>

                            <!-- Quick Comment Box -->
                            @auth
                            <div x-show="showCommentBox" x-transition class="mt-3 pt-3 border-t border-gray-100">
                                <form onsubmit="addQuickComment(event, {{ $post->id }})" class="flex gap-2">
                                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <input type="text" 
                                           id="quick-comment-{{ $post->id }}"
                                           placeholder="Write a comment..." 
                                           class="flex-1 border border-gray-200 rounded-full px-4 py-2 text-sm focus:outline-none focus:border-blue-500"
                                           required>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm font-medium hover:bg-blue-700 transition">
                                        Post
                                    </button>
                                </form>
                            </div>
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-pen-fancy text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No posts yet</h3>
                <p class="text-gray-500 mb-6 max-w-md mx-auto">
                    Be the first to share something with the alumni community!
                </p>
                @if(auth()->check() && (auth()->user()->isAlumnus() || auth()->user()->isSuperAdmin()))
                    <a href="{{ route('posts.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition">
                        <i class="fas fa-plus"></i> Create the First Post
                    </a>
                @else
                    <p class="text-gray-400 text-sm">Sign in to create posts.</p>
                @endif
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Toggle Like
    function toggleLike(postId, button) {
        fetch(`/posts/${postId}/like`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const icon = button.querySelector('i');
                const text = button.querySelector('span');
                
                if (data.liked) {
                    button.classList.remove('text-gray-600');
                    button.classList.add('text-red-500');
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    text.textContent = 'Liked';
                } else {
                    button.classList.remove('text-red-500');
                    button.classList.add('text-gray-600');
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    text.textContent = 'Like';
                }
                
                // Update like count in stats
                const article = button.closest('article');
                const statsSection = article.querySelector('.px-4.py-2.flex.items-center.justify-between');
                if (statsSection) {
                    const likeCount = statsSection.querySelector('.flex.items-center.gap-1 span:last-child');
                    if (likeCount) {
                        likeCount.textContent = `${data.likes_count} ${data.likes_count === 1 ? 'like' : 'likes'}`;
                    }
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Add Quick Comment
    function addQuickComment(event, postId) {
        event.preventDefault();
        
        const input = document.getElementById(`quick-comment-${postId}`);
        const content = input.value.trim();
        
        if (!content) return;

        fetch(`/posts/${postId}/comments`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ content: content })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                input.value = '';
                // Redirect to post page to see the comment
                window.location.href = `/posts/${postId}`;
            } else {
                alert(data.message || 'Failed to add comment');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
</script>
@endpush
@endsection
