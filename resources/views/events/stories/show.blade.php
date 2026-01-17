@extends('layouts.app')

@section('title', 'Story - ' . $event->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Event Story</h1>
            <p class="mt-1 text-sm text-gray-600">
                {{ $event->title }} - {{ $event->start_at->format('F d, Y') }}
            </p>
        </div>
        <div>
            <a href="{{ route('events.stories.index', $event->id) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Stories
            </a>
        </div>
    </div>

    <!-- Story Content -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($story->image_path)
        <div class="w-full overflow-hidden">
            <img src="{{ $story->image_url }}" alt="Story image" class="w-full object-cover max-h-96">
        </div>
        @endif
        <div class="p-6">
            <div class="flex items-center mb-6">
                <div class="h-12 w-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr($story->user->name, 0, 2)) }}
                </div>
                <div class="ml-3">
                    <p class="text-lg font-medium text-gray-900">{{ $story->user->name }}</p>
                    <p class="text-sm text-gray-500">Posted {{ $story->created_at->diffForHumans() }}</p>
                </div>
            </div>
            
            @if($story->content)
            <div class="prose max-w-none mb-6">
                <p>{{ $story->content }}</p>
            </div>
            @endif
            
            <div class="flex items-center justify-between border-t pt-4 mt-4">
                <button class="like-button text-gray-500 hover:text-blue-600 flex items-center" data-story-id="{{ $story->id }}">
                    <i class="far fa-heart mr-1"></i> <span class="like-count">{{ $story->likes }}</span> likes
                </button>
                
                @if(Auth::id() === $story->user_id || in_array(Auth::user()->role, ['super_admin', 'department_admin']))
                <form action="{{ route('events.stories.destroy', [$event->id, $story->id]) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Are you sure you want to delete this story?')">
                        <i class="fas fa-trash mr-1"></i> Delete Story
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Like functionality
        document.querySelector('.like-button').addEventListener('click', function() {
            const storyId = this.getAttribute('data-story-id');
            const likeCount = this.querySelector('.like-count');
            
            fetch(`/events/{{ $event->id }}/stories/${storyId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    likeCount.textContent = data.likes;
                    this.querySelector('i').classList.remove('far');
                    this.querySelector('i').classList.add('fas');
                    this.classList.remove('text-gray-500');
                    this.classList.add('text-blue-600');
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
</script>
@endsection
