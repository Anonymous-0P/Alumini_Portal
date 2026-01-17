@extends('layouts.app')

@section('title', 'Add Story - ' . $event->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Add Story</h1>
            <p class="mt-1 text-sm text-gray-600">
                Share your experience from {{ $event->title }}
            </p>
        </div>
        <div>
            <a href="{{ route('events.stories.index', $event->id) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Stories
            </a>
        </div>
    </div>

    <!-- Story Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('events.stories.store', $event->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            @if ($errors->any())
            <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700">
                            Please fix the following errors:
                        </p>
                        <ul class="mt-1 text-xs text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif
            
            <div class="mb-6">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Your Story</label>
                <textarea id="content" name="content" rows="5" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('content') border-red-500 @enderror" placeholder="Share your experience from this event...">{{ old('content') }}</textarea>
                @error('content')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">You must include either text or an image (or both)</p>
            </div>
            
            <div class="mb-6">
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Add Image</label>
                <div class="mt-1 flex items-center">
                    <label class="block w-full">
                        <span class="sr-only">Choose image</span>
                        <input type="file" id="image" name="image" accept="image/*" class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100
                            @error('image') border-red-500 @enderror"
                            onchange="previewImage(event)"
                        />
                    </label>
                </div>
                @error('image')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Accepted formats: JPEG, PNG, GIF (max 2MB)</p>
                
                <div id="image-preview-container" class="mt-3 hidden">
                    <img id="image-preview" src="#" alt="Preview" class="h-40 rounded-md object-cover">
                    <button type="button" onclick="removeImage()" class="mt-2 text-sm text-red-600 hover:text-red-800">
                        <i class="fas fa-times mr-1"></i>Remove Image
                    </button>
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-paper-plane mr-2"></i>Post Story
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
                document.getElementById('image-preview-container').classList.remove('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function removeImage() {
        document.getElementById('image').value = '';
        document.getElementById('image-preview-container').classList.add('hidden');
    }
</script>
@endsection
