@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-800 font-medium mb-6 inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Posts
        </a>

        <!-- Post Card -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <!-- Post Header -->
            <div class="flex items-start justify-between mb-6">
                <div class="flex items-center gap-4 flex-1">
                    <!-- User Avatar -->
                    <div class="flex-shrink-0">
                        @if($post->user->profile_picture)
                            <img src="{{ asset('storage/' . $post->user->profile_picture) }}" alt="{{ $post->user->name }}" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-xl">
                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    
                    <!-- User Info -->
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $post->user->name }}</h3>
                        <p class="text-gray-600">
                            @if($post->user->current_position)
                                {{ $post->user->current_position }}
                                @if($post->user->current_company)
                                    at {{ $post->user->current_company }}
                                @endif
                            @else
                                Alumni Member
                            @endif
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            Posted {{ $post->approved_at->format('M d, Y') }} at {{ $post->approved_at->format('g:i A') }}
                        </p>
                    </div>
                </div>

                <!-- Delete Button -->
                @if(auth()->check() && (auth()->user()->id === $post->user_id || auth()->user()->isSuperAdmin()))
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Delete post">
                            <i class="fas fa-trash text-lg"></i>
                        </button>
                    </form>
                @endif
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-200 my-6"></div>

            <!-- Post Title -->
            @if($post->title)
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
            @endif

            <!-- Post Content -->
            <div class="text-gray-700 leading-relaxed mb-6 text-lg">
                {!! nl2br(e($post->content)) !!}
            </div>

            <!-- Post Image -->
            @if($post->image_path)
                <div class="mb-6 rounded-lg overflow-hidden">
                    @if(file_exists(storage_path('app/public/' . $post->image_path)))
                        <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post image" class="w-full h-auto object-cover max-h-96">
                    @else
                        <div class="bg-gray-100 h-48 flex items-center justify-center text-gray-400">
                            <i class="fas fa-image text-4xl"></i>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Post Stats -->
            @php
                $likesCount = $post->likes()->count();
                $commentsCount = $post->allComments()->count();
                $isLiked = auth()->check() ? $post->isLikedBy(auth()->user()) : false;
            @endphp
            
            @if($likesCount > 0 || $commentsCount > 0)
            <div class="flex items-center justify-between py-3 text-sm text-gray-500 border-t border-gray-200">
                @if($likesCount > 0)
                <div class="flex items-center gap-2 cursor-pointer hover:underline" onclick="showLikesModal()">
                    <span class="flex items-center justify-center w-6 h-6 bg-red-500 rounded-full">
                        <i class="fas fa-heart text-white text-xs"></i>
                    </span>
                    <span id="likes-count-display">{{ $likesCount }} {{ Str::plural('like', $likesCount) }}</span>
                </div>
                @else
                <div></div>
                @endif
                @if($commentsCount > 0)
                <span id="comments-count-display">{{ $commentsCount }} {{ Str::plural('comment', $commentsCount) }}</span>
                @endif
            </div>
            @endif

            <!-- Post Actions -->
            <div class="flex items-center justify-between py-3 border-t border-gray-200">
                <div class="flex items-center gap-2">
                    @auth
                    <button id="like-button" onclick="toggleLike()" 
                            class="flex items-center gap-2 px-6 py-2 rounded-lg hover:bg-gray-100 transition {{ $isLiked ? 'text-red-500' : 'text-gray-600 hover:text-red-500' }}">
                        <i id="like-icon" class="{{ $isLiked ? 'fas' : 'far' }} fa-heart text-xl"></i>
                        <span id="like-text" class="font-medium">{{ $isLiked ? 'Liked' : 'Like' }}</span>
                    </button>
                    <button onclick="document.getElementById('comment-input').focus()" 
                            class="flex items-center gap-2 px-6 py-2 rounded-lg hover:bg-gray-100 transition text-gray-600 hover:text-blue-500">
                        <i class="far fa-comment text-xl"></i>
                        <span class="font-medium">Comment</span>
                    </button>
                    @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-6 py-2 rounded-lg hover:bg-gray-100 transition text-gray-600">
                        <i class="far fa-heart text-xl"></i>
                        <span class="font-medium">Like</span>
                    </a>
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-6 py-2 rounded-lg hover:bg-gray-100 transition text-gray-600">
                        <i class="far fa-comment text-xl"></i>
                        <span class="font-medium">Comment</span>
                    </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6" id="comments-section">
            <h3 class="text-lg font-bold text-gray-900 mb-4">
                <i class="fas fa-comments mr-2 text-blue-600"></i> Comments
                <span class="text-gray-500 font-normal text-sm" id="comments-count">({{ $commentsCount }})</span>
            </h3>

            <!-- Add Comment Form -->
            @auth
            <form id="comment-form" onsubmit="addComment(event)" class="mb-6">
                <div class="flex gap-3">
                    <div class="flex-shrink-0">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" 
                                 alt="{{ auth()->user()->name }}" 
                                 class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <textarea id="comment-input" 
                                  placeholder="Write a comment..." 
                                  class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 resize-none"
                                  rows="2"></textarea>
                        <div class="flex justify-end mt-2">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                                Post Comment
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            @else
            <div class="mb-6 p-4 bg-gray-50 rounded-lg text-center">
                <p class="text-gray-600">
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">Log in</a> to join the conversation
                </p>
            </div>
            @endauth

            <!-- Comments List -->
            <div id="comments-list" class="space-y-4">
                @forelse($post->comments as $comment)
                <div class="flex gap-3" id="comment-{{ $comment->id }}">
                    <div class="flex-shrink-0">
                        @if($comment->user->profile_picture)
                            <img src="{{ asset('storage/' . $comment->user->profile_picture) }}" 
                                 alt="{{ $comment->user->name }}" 
                                 class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gray-400 flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="bg-gray-100 rounded-lg px-4 py-3">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-semibold text-gray-900 text-sm">{{ $comment->user->name }}</span>
                                @if($comment->canDelete(auth()->user()))
                                <button onclick="deleteComment({{ $comment->id }})" 
                                        class="text-gray-400 hover:text-red-500 transition text-xs">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                            <p class="text-gray-700 text-sm">{{ $comment->content }}</p>
                        </div>
                        <div class="flex items-center gap-4 mt-1 text-xs text-gray-500 px-2">
                            <span>{{ $comment->created_at->diffForHumans() }}</span>
                            @auth
                            <button onclick="showReplyForm({{ $comment->id }})" class="hover:text-blue-600 font-medium">Reply</button>
                            @endauth
                        </div>

                        <!-- Reply Form (Hidden by default) -->
                        @auth
                        <div id="reply-form-{{ $comment->id }}" class="hidden mt-3">
                            <form onsubmit="addReply(event, {{ $comment->id }})" class="flex gap-2">
                                <input type="text" 
                                       id="reply-input-{{ $comment->id }}"
                                       placeholder="Write a reply..." 
                                       class="flex-1 border border-gray-200 rounded-full px-4 py-2 text-sm focus:outline-none focus:border-blue-500">
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-full text-sm font-medium hover:bg-blue-700 transition">
                                    Reply
                                </button>
                            </form>
                        </div>
                        @endauth

                        <!-- Replies -->
                        @if($comment->replies->count() > 0)
                        <div class="mt-3 space-y-3 pl-4 border-l-2 border-gray-200">
                            @foreach($comment->replies as $reply)
                            <div class="flex gap-3" id="comment-{{ $reply->id }}">
                                <div class="flex-shrink-0">
                                    @if($reply->user->profile_picture)
                                        <img src="{{ asset('storage/' . $reply->user->profile_picture) }}" 
                                             alt="{{ $reply->user->name }}" 
                                             class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gray-400 flex items-center justify-center text-white font-semibold text-xs">
                                            {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="bg-gray-50 rounded-lg px-3 py-2">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="font-semibold text-gray-900 text-xs">{{ $reply->user->name }}</span>
                                            @if($reply->canDelete(auth()->user()))
                                            <button onclick="deleteComment({{ $reply->id }})" 
                                                    class="text-gray-400 hover:text-red-500 transition text-xs">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                        <p class="text-gray-700 text-xs">{{ $reply->content }}</p>
                                    </div>
                                    <span class="text-xs text-gray-500 px-2">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <div id="no-comments" class="text-center py-8 text-gray-500">
                    <i class="far fa-comment-dots text-4xl mb-2"></i>
                    <p>No comments yet. Be the first to comment!</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Related Posts Section (Optional) -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">More from {{ $post->user->name }}</h2>
            
            @php
                $relatedPosts = \App\Models\Post::where('user_id', $post->user_id)
                    ->where('id', '!=', $post->id)
                    ->approved()
                    ->latest('approved_at')
                    ->limit(3)
                    ->get();
            @endphp

            @if($relatedPosts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $relatedPost)
                        <a href="{{ route('posts.show', $relatedPost->id) }}" class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden group">
                            <div class="p-4">
                                @if($relatedPost->image_path)
                                    <div class="mb-3 rounded overflow-hidden h-40">
                                        <img src="{{ asset('storage/' . $relatedPost->image_path) }}" alt="Post" class="w-full h-full object-cover group-hover:scale-105 transition">
                                    </div>
                                @endif
                                
                                @if($relatedPost->title)
                                    <h3 class="font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition">{{ Str::limit($relatedPost->title, 50) }}</h3>
                                @endif
                                
                                <p class="text-gray-600 text-sm mb-3">{{ Str::limit($relatedPost->content, 100) }}</p>
                                
                                <p class="text-xs text-gray-500">
                                    {{ $relatedPost->approved_at->diffForHumans() }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600 text-center py-8">No other posts from this user yet.</p>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    const postId = {{ $post->id }};
    const csrfToken = '{{ csrf_token() }}';

    // Toggle Like
    function toggleLike() {
        fetch(`/posts/${postId}/like`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const button = document.getElementById('like-button');
                const icon = document.getElementById('like-icon');
                const text = document.getElementById('like-text');
                const countDisplay = document.getElementById('likes-count-display');
                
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
                
                if (countDisplay) {
                    countDisplay.textContent = `${data.likes_count} ${data.likes_count === 1 ? 'like' : 'likes'}`;
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Add Comment
    function addComment(event) {
        event.preventDefault();
        
        const input = document.getElementById('comment-input');
        const content = input.value.trim();
        
        if (!content) return;

        fetch(`/posts/${postId}/comments`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ content: content })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                input.value = '';
                // Reload page to show new comment
                location.reload();
            } else {
                alert(data.message || 'Failed to add comment');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }

    // Show Reply Form
    function showReplyForm(commentId) {
        const form = document.getElementById(`reply-form-${commentId}`);
        form.classList.toggle('hidden');
        if (!form.classList.contains('hidden')) {
            document.getElementById(`reply-input-${commentId}`).focus();
        }
    }

    // Add Reply
    function addReply(event, parentId) {
        event.preventDefault();
        
        const input = document.getElementById(`reply-input-${parentId}`);
        const content = input.value.trim();
        
        if (!content) return;

        fetch(`/posts/${postId}/comments`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ 
                content: content,
                parent_id: parentId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                input.value = '';
                // Reload page to show new reply
                location.reload();
            } else {
                alert(data.message || 'Failed to add reply');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }

    // Delete Comment
    function deleteComment(commentId) {
        if (!confirm('Are you sure you want to delete this comment?')) return;

        fetch(`/posts/${postId}/comments/${commentId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const commentElement = document.getElementById(`comment-${commentId}`);
                if (commentElement) {
                    commentElement.remove();
                }
                
                // Update count
                const countElement = document.getElementById('comments-count');
                if (countElement) {
                    countElement.textContent = `(${data.comments_count})`;
                }
                
                const countDisplay = document.getElementById('comments-count-display');
                if (countDisplay) {
                    countDisplay.textContent = `${data.comments_count} ${data.comments_count === 1 ? 'comment' : 'comments'}`;
                }
            } else {
                alert(data.message || 'Failed to delete comment');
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
