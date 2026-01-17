@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Create a New Post</h1>
            <p class="text-gray-600 mt-2">Share your thoughts, experiences, or updates with the alumni community. Your post will be reviewed by our team before being published.</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Title Field -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Post Title <span class="text-gray-500">(Optional)</span>
                    </label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        value="{{ old('title') }}"
                        placeholder="Give your post a title (e.g., 'Career Tips', 'Project Update')"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        maxlength="255"
                    >
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content Field -->
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Post Content <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="content" 
                        name="content" 
                        rows="10"
                        placeholder="Share your thoughts, experiences, or updates... (Minimum 10 characters)"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                        required
                    >{{ old('content') }}</textarea>
                    <div class="flex justify-between items-center mt-2">
                        <p class="text-gray-500 text-sm">Minimum 10 characters, maximum 5000 characters</p>
                        <span id="charCount" class="text-gray-500 text-sm">0 / 5000</span>
                    </div>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                        Upload Image <span class="text-gray-500">(Optional)</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition" id="dropZone">
                        <input 
                            type="file" 
                            id="image" 
                            name="image" 
                            accept="image/*"
                            class="hidden"
                        >
                        <div id="uploadPrompt">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                            <p class="text-gray-600 font-medium">Drag and drop your image here</p>
                            <p class="text-gray-500 text-sm">or <span class="text-blue-600 font-medium">click to browse</span></p>
                            <p class="text-gray-500 text-xs mt-2">Supported formats: JPEG, PNG, GIF (Max 5MB)</p>
                        </div>
                        <div id="uploadPreview" class="hidden">
                            <img id="previewImage" src="" alt="Preview" class="max-h-64 mx-auto mb-4 rounded">
                            <p id="fileName" class="text-gray-600 font-medium mb-2"></p>
                            <button type="button" id="removeImage" class="text-red-600 text-sm hover:text-red-800">Remove Image</button>
                        </div>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Info Box -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                        <div class="text-sm text-blue-800">
                            <p class="font-medium mb-1">Before you submit:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>Ensure your post is relevant and respectful</li>
                                <li>Avoid sharing personal or sensitive information</li>
                                <li>Your post will be reviewed before being published</li>
                                <li>You'll receive a notification once it's approved or rejected</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex gap-4 pt-4">
                    <button 
                        type="submit" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition"
                    >
                        <i class="fas fa-paper-plane mr-2"></i> Submit for Approval
                    </button>
                    <a 
                        href="{{ route('posts.index') }}" 
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg text-center transition"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Character counter
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('charCount');
    
    contentTextarea.addEventListener('input', function() {
        charCount.textContent = this.value.length + ' / 5000';
    });

    // Image upload handling
    const dropZone = document.getElementById('dropZone');
    const imageInput = document.getElementById('image');
    const uploadPrompt = document.getElementById('uploadPrompt');
    const uploadPreview = document.getElementById('uploadPreview');
    const previewImage = document.getElementById('previewImage');
    const fileName = document.getElementById('fileName');
    const removeImageBtn = document.getElementById('removeImage');

    // Click to upload
    dropZone.addEventListener('click', () => imageInput.click());

    // Drag and drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-blue-500', 'bg-blue-50');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            imageInput.files = files;
            handleImageSelect();
        }
    });

    // File input change
    imageInput.addEventListener('change', handleImageSelect);

    function handleImageSelect() {
        const file = imageInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImage.src = e.target.result;
                fileName.textContent = file.name;
                uploadPrompt.classList.add('hidden');
                uploadPreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    // Remove image
    removeImageBtn.addEventListener('click', () => {
        imageInput.value = '';
        uploadPrompt.classList.remove('hidden');
        uploadPreview.classList.add('hidden');
    });

    // Show preview if image was already selected (for validation errors)
    if (imageInput.files.length > 0) {
        handleImageSelect();
    }
</script>
@endsection
