@extends('layouts.app')

@section('title', $event->title . ' - Stories')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $event->title }} - Stories</h1>
            <p class="mt-1 text-sm text-gray-600">
                {{ $event->start_at->format('F d, Y') }} • {{ $event->location }}
            </p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('events.show', $event->id) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Event
            </a>
            @if($event->end_at < now())
            <a href="{{ route('events.stories.create', $event->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-plus mr-2"></i>Add Story
            </a>
            @endif
        </div>
    </div>

    <!-- Stories Grid -->
    <div class="mt-8">
        @if($stories->isEmpty())
            <div class="bg-white rounded-lg shadow p-8 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100">
                    <i class="fas fa-book-open text-blue-600 text-2xl"></i>
                </div>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No stories yet</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Be the first to share your experience from this event!
                </p>
                @if($event->end_at < now())
                <div class="mt-6">
                    <a href="{{ route('events.stories.create', $event->id) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>Add Your Story
                    </a>
                </div>
                @else
                <div class="mt-6">
                    <p class="text-sm text-gray-500">
                        You can add stories after the event has ended.
                    </p>
                </div>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($stories as $story)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    @if($story->image_path)
                    <div class="h-48 w-full overflow-hidden">
                        <img src="{{ $story->image_url }}" alt="Story image" class="w-full h-full object-cover">
                    </div>
                    @endif
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($story->user->name, 0, 2)) }}
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ $story->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $story->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @if($story->content)
                        <p class="text-gray-700 text-sm mb-4">{{ $story->content }}</p>
                        @endif
                        <div class="flex items-center justify-between">
                            <button class="like-button text-gray-500 hover:text-blue-600 flex items-center text-sm" data-story-id="{{ $story->id }}">
                                <i class="far fa-heart mr-1"></i> <span class="like-count">{{ $story->likes }}</span> likes
                            </button>
                            
                            @if(Auth::id() === $story->user_id || in_array(Auth::user()->role, ['super_admin', 'department_admin']))
                            <form action="{{ route('events.stories.destroy', [$event->id, $story->id]) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Are you sure you want to delete this story?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Like functionality
        document.querySelectorAll('.like-button').forEach(button => {
            button.addEventListener('click', function() {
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
    });
</script>
@endsection
