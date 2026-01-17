@extends('layouts.app')

@section('title', 'Edit News Article - Alumni Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li>
                    <a href="{{ route('news.index') }}" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-newspaper"></i>
                        <span class="ml-1">News</span>
                    </a>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                    <a href="{{ route('news.show', $news) }}" class="text-gray-500 hover:text-gray-700">{{ Str::limit($news->title, 30) }}</a>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                    <span class="text-gray-900 font-medium">Edit</span>
                </li>
            </ol>
        </nav>
        <h1 class="text-3xl font-bold text-gray-900">Edit News Article</h1>
        <p class="mt-2 text-gray-600">Update the news article details</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <form action="{{ route('news.update', $news) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Title Field -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Article Title <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    value="{{ old('title', $news->title) }}"
                    placeholder="Enter a compelling headline for your news article"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('title') border-red-500 @enderror"
                    required
                    maxlength="255"
                >
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category Selection -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                    Category <span class="text-red-500">*</span>
                </label>
                <select 
                    id="category" 
                    name="category"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                >
                    <option value="institutional" {{ old('category', $news->category) == 'institutional' ? 'selected' : '' }}>Institutional</option>
                    <option value="alumni-success" {{ old('category', $news->category) == 'alumni-success' ? 'selected' : '' }}>Alumni Success</option>
                    <option value="events" {{ old('category', $news->category) == 'events' ? 'selected' : '' }}>Events</option>
                    <option value="achievements" {{ old('category', $news->category) == 'achievements' ? 'selected' : '' }}>Achievements</option>
                    <option value="announcements" {{ old('category', $news->category) == 'announcements' ? 'selected' : '' }}>Announcements</option>
                </select>
            </div>

            <!-- Scope Selection -->
            @if(auth()->user()->role === 'super_admin')
            <div>
                <label for="scope" class="block text-sm font-medium text-gray-700 mb-2">
                    Visibility Scope <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none hover:border-blue-500 transition {{ old('scope', $news->scope) == 'global' ? 'border-blue-600 ring-2 ring-blue-600' : 'border-gray-300' }}">
                        <input type="radio" name="scope" value="global" class="sr-only" {{ old('scope', $news->scope) == 'global' ? 'checked' : '' }}>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">
                                    <i class="fas fa-globe text-blue-600 mr-2"></i>All Alumni
                                </span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Visible to everyone</span>
                            </span>
                        </span>
                    </label>
                    
                    <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none hover:border-blue-500 transition {{ old('scope', $news->scope) == 'department' ? 'border-blue-600 ring-2 ring-blue-600' : 'border-gray-300' }}">
                        <input type="radio" name="scope" value="department" class="sr-only" {{ old('scope', $news->scope) == 'department' ? 'checked' : '' }}>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">
                                    <i class="fas fa-building text-green-600 mr-2"></i>Department
                                </span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Specific department</span>
                            </span>
                        </span>
                    </label>
                    
                    <label class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none hover:border-blue-500 transition {{ old('scope', $news->scope) == 'chapter' ? 'border-blue-600 ring-2 ring-blue-600' : 'border-gray-300' }}">
                        <input type="radio" name="scope" value="chapter" class="sr-only" {{ old('scope', $news->scope) == 'chapter' ? 'checked' : '' }}>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">
                                    <i class="fas fa-users text-purple-600 mr-2"></i>Chapter
                                </span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Specific chapter</span>
                            </span>
                        </span>
                    </label>
                </div>
            </div>
            @endif

            <!-- Content Field -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                    Article Content <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="content" 
                    name="content" 
                    rows="12"
                    placeholder="Write your news article content here..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none transition @error('content') border-red-500 @enderror"
                    required
                >{{ old('content', $news->content) }}</textarea>
                <div class="flex justify-between items-center mt-2">
                    <p class="text-gray-500 text-sm">Be clear, concise, and informative</p>
                    <span id="charCount" class="text-gray-500 text-sm">0 characters</span>
                </div>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Meta Info -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Article Information</h4>
                <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                    <div>
                        <span class="font-medium">Created:</span>
                        {{ $news->created_at->format('M d, Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">Last Updated:</span>
                        {{ $news->updated_at->format('M d, Y H:i') }}
                    </div>
                    @if($news->creator)
                    <div>
                        <span class="font-medium">Author:</span>
                        {{ $news->creator->first_name }} {{ $news->creator->last_name }}
                    </div>
                    @endif
                    <div>
                        <span class="font-medium">Published:</span>
                        {{ $news->published_at ? $news->published_at->format('M d, Y H:i') : 'Not published' }}
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-gray-200">
                <button 
                    type="submit" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition flex items-center justify-center"
                >
                    <i class="fas fa-save mr-2"></i> Update Article
                </button>
                <a 
                    href="{{ route('news.show', $news) }}" 
                    class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-3 px-6 rounded-lg text-center transition flex items-center justify-center"
                >
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Character counter
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('charCount');
    
    function updateCharCount() {
        const count = contentTextarea.value.length;
        charCount.textContent = count + ' characters';
    }
    
    contentTextarea.addEventListener('input', updateCharCount);
    updateCharCount(); // Initialize on page load

    // Scope radio button styling
    const scopeRadios = document.querySelectorAll('input[name="scope"]');
    scopeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            scopeRadios.forEach(r => {
                const label = r.closest('label');
                if (r.checked) {
                    label.classList.remove('border-gray-300');
                    label.classList.add('border-blue-600', 'ring-2', 'ring-blue-600');
                } else {
                    label.classList.add('border-gray-300');
                    label.classList.remove('border-blue-600', 'ring-2', 'ring-blue-600');
                }
            });
        });
    });
</script>
@endsection
