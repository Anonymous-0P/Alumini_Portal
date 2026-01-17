@extends('layouts.app')

@section('title', 'Create News Article - Alumni Portal')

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
                    <span class="text-gray-900 font-medium">Create Article</span>
                </li>
            </ol>
        </nav>
        <h1 class="text-3xl font-bold text-gray-900">Create News Article</h1>
        <p class="mt-2 text-gray-600">Share important updates, announcements, and news with the alumni community</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <form action="{{ route('news.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Title Field -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Article Title <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    value="{{ old('title') }}"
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
                    <option value="institutional" {{ old('category') == 'institutional' ? 'selected' : '' }}>Institutional</option>
                    <option value="alumni-success" {{ old('category') == 'alumni-success' ? 'selected' : '' }}>Alumni Success</option>
                    <option value="events" {{ old('category') == 'events' ? 'selected' : '' }}>Events</option>
                    <option value="achievements" {{ old('category') == 'achievements' ? 'selected' : '' }}>Achievements</option>
                    <option value="announcements" {{ old('category') == 'announcements' ? 'selected' : '' }}>Announcements</option>
                </select>
            </div>

            <!-- Scope Selection -->
            <div>
                <label for="scope" class="block text-sm font-medium text-gray-700 mb-2">
                    Visibility Scope <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="relative flex cursor-pointer rounded-lg border border-gray-300 bg-white p-4 shadow-sm focus:outline-none hover:border-blue-500 transition">
                        <input type="radio" name="scope" value="global" class="sr-only" {{ old('scope', 'global') == 'global' ? 'checked' : '' }}>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">
                                    <i class="fas fa-globe text-blue-600 mr-2"></i>All Alumni
                                </span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Visible to everyone</span>
                            </span>
                        </span>
                        <span class="pointer-events-none absolute -inset-px rounded-lg border-2 border-transparent peer-checked:border-blue-600" aria-hidden="true"></span>
                    </label>
                    
                    <label class="relative flex cursor-pointer rounded-lg border border-gray-300 bg-white p-4 shadow-sm focus:outline-none hover:border-blue-500 transition">
                        <input type="radio" name="scope" value="department" class="sr-only" {{ old('scope') == 'department' ? 'checked' : '' }}>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">
                                    <i class="fas fa-building text-green-600 mr-2"></i>Department
                                </span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Specific department</span>
                            </span>
                        </span>
                        <span class="pointer-events-none absolute -inset-px rounded-lg border-2 border-transparent peer-checked:border-blue-600" aria-hidden="true"></span>
                    </label>
                    
                    <label class="relative flex cursor-pointer rounded-lg border border-gray-300 bg-white p-4 shadow-sm focus:outline-none hover:border-blue-500 transition">
                        <input type="radio" name="scope" value="chapter" class="sr-only" {{ old('scope') == 'chapter' ? 'checked' : '' }}>
                        <span class="flex flex-1">
                            <span class="flex flex-col">
                                <span class="block text-sm font-medium text-gray-900">
                                    <i class="fas fa-users text-purple-600 mr-2"></i>Chapter
                                </span>
                                <span class="mt-1 flex items-center text-sm text-gray-500">Specific chapter</span>
                            </span>
                        </span>
                        <span class="pointer-events-none absolute -inset-px rounded-lg border-2 border-transparent peer-checked:border-blue-600" aria-hidden="true"></span>
                    </label>
                </div>
            </div>

            <!-- Content Field -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                    Article Content <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="content" 
                    name="content" 
                    rows="12"
                    placeholder="Write your news article content here... You can include details, quotes, and important information."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none transition @error('content') border-red-500 @enderror"
                    required
                >{{ old('content') }}</textarea>
                <div class="flex justify-between items-center mt-2">
                    <p class="text-gray-500 text-sm">Be clear, concise, and informative</p>
                    <span id="charCount" class="text-gray-500 text-sm">0 characters</span>
                </div>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tips Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-lightbulb text-blue-600 mt-1 mr-3"></i>
                    <div class="text-sm text-blue-800">
                        <p class="font-medium mb-2">Tips for a great news article:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Use a clear, attention-grabbing headline</li>
                            <li>Include the most important information first</li>
                            <li>Keep paragraphs short and easy to read</li>
                            <li>Proofread before publishing</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-gray-200">
                <button 
                    type="submit" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition flex items-center justify-center"
                >
                    <i class="fas fa-paper-plane mr-2"></i> Publish Article
                </button>
                <a 
                    href="{{ route('news.index') }}" 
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
        
        // Initialize on page load
        if (radio.checked) {
            const label = radio.closest('label');
            label.classList.remove('border-gray-300');
            label.classList.add('border-blue-600', 'ring-2', 'ring-blue-600');
        }
    });
</script>
@endsection
