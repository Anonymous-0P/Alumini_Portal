@extends('layouts.app')

@section('title', 'Edit Institution - Super Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-3 mb-4">
            <a href="{{ route('admin.institutions.index') }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Edit Institution</h1>
        </div>
        <p class="text-gray-600">Update {{ $institution->name }} details</p>
    </div>

    <!-- Form -->
    <div class="bg-white shadow rounded-lg">
        <form action="{{ route('admin.institutions.update', $institution) }}" method="POST" enctype="multipart/form-data" class="space-y-6 p-6">
            @csrf
            @method('PUT')

            <!-- Institution Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Institution Name *</label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       value="{{ old('name', $institution->name) }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                       placeholder="e.g., Manipal Institute of Technology"
                       required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Subdomain -->
            <div>
                <label for="subdomain" class="block text-sm font-medium text-gray-700 mb-2">Subdomain *</label>
                <div class="flex">
                    <input type="text" 
                           name="subdomain" 
                           id="subdomain" 
                           value="{{ old('subdomain', $institution->subdomain) }}"
                           class="flex-1 border border-gray-300 rounded-l-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('subdomain') border-red-500 @enderror"
                           placeholder="e.g., manipal"
                           pattern="[a-z0-9-]+"
                           required>
                    <span class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 bg-gray-50 text-gray-500 text-sm rounded-r-md">
                        .alumni-portal.com
                    </span>
                </div>
                <p class="mt-1 text-sm text-gray-500">Only lowercase letters, numbers, and hyphens allowed</p>
                @error('subdomain')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Brand Colors -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="brand_color_primary" class="block text-sm font-medium text-gray-700 mb-2">Primary Brand Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" 
                               name="brand_color_primary" 
                               id="brand_color_primary" 
                               value="{{ old('brand_color_primary', $institution->brand_color_primary ?? '#1d4ed8') }}"
                               class="w-12 h-10 border border-gray-300 rounded cursor-pointer">
                        <input type="text" 
                               class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="#1d4ed8"
                               readonly
                               id="primary_color_display">
                    </div>
                    @error('brand_color_primary')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="brand_color_accent" class="block text-sm font-medium text-gray-700 mb-2">Accent Brand Color</label>
                    <div class="flex space-x-2">
                        <input type="color" 
                               name="brand_color_accent" 
                               id="brand_color_accent" 
                               value="{{ old('brand_color_accent', $institution->brand_color_accent ?? '#9333ea') }}"
                               class="w-12 h-10 border border-gray-300 rounded cursor-pointer">
                        <input type="text" 
                               class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="#9333ea"
                               readonly
                               id="accent_color_display">
                    </div>
                    @error('brand_color_accent')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Brand Logo Upload -->
            <div>
                <label for="brand_logo" class="block text-sm font-medium text-gray-700 mb-2">Brand Logo</label>
                
                @if($institution->brand_logo)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Current Logo:</p>
                        <div class="flex items-center space-x-4">
                            <img src="{{ $institution->logo_url }}" alt="Current Logo" class="h-16 w-16 object-contain border border-gray-300 rounded">
                            <div>
                                <p class="text-sm text-gray-500">{{ basename($institution->brand_logo) }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Image Preview Container -->
                <div id="image-preview" class="hidden mb-4">
                    <p class="text-sm text-gray-600 mb-2">New Logo Preview:</p>
                    <div class="flex items-center space-x-4">
                        <img id="preview-image" src="" alt="Logo Preview" class="h-16 w-16 object-contain border border-gray-300 rounded">
                        <button type="button" id="remove-preview" class="text-red-600 hover:text-red-800 text-sm">
                            <i class="fas fa-times mr-1"></i>Remove
                        </button>
                    </div>
                </div>

                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600">
                            <label for="brand_logo" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                <span>{{ $institution->brand_logo ? 'Replace logo' : 'Upload a logo' }}</span>
                                <input id="brand_logo" name="brand_logo" type="file" class="sr-only" accept="image/*">
                            </label>
                            <p class="pl-1">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                    </div>
                </div>
                <p class="mt-1 text-sm text-gray-500">Optional: Upload a new logo to replace the current one</p>
                @error('brand_logo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>


            <!-- Institution Stats -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-gray-900 mb-3">Institution Statistics</h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Total Users:</span>
                        <span class="font-medium ml-2">{{ $institution->users->count() }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Departments:</span>
                        <span class="font-medium ml-2">{{ $institution->departments->count() }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Created:</span>
                        <span class="font-medium ml-2">{{ $institution->created_at->format('M d, Y') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Last Updated:</span>
                        <span class="font-medium ml-2">{{ $institution->updated_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-between pt-6 border-t border-gray-200">
                <div>
                    <a href="{{ route('admin.institutions.show', $institution) }}" class="bg-green-100 hover:bg-green-200 text-green-800 px-4 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-eye mr-2"></i>View Details
                    </a>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.institutions.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-sm font-medium">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-save mr-2"></i>Update Institution
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update color display fields
    const primaryColorInput = document.getElementById('brand_color_primary');
    const primaryColorDisplay = document.getElementById('primary_color_display');
    const accentColorInput = document.getElementById('brand_color_accent');
    const accentColorDisplay = document.getElementById('accent_color_display');

    function updateColorDisplay() {
        primaryColorDisplay.value = primaryColorInput.value;
        accentColorDisplay.value = accentColorInput.value;
    }

    primaryColorInput.addEventListener('input', updateColorDisplay);
    accentColorInput.addEventListener('input', updateColorDisplay);
    
    // Initialize display
    updateColorDisplay();

    // Image preview functionality
    const logoInput = document.getElementById('brand_logo');
    const imagePreview = document.getElementById('image-preview');
    const previewImage = document.getElementById('preview-image');
    const removePreview = document.getElementById('remove-preview');

    logoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                imagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    removePreview.addEventListener('click', function() {
        logoInput.value = '';
        imagePreview.classList.add('hidden');
        previewImage.src = '';
    });
});
</script>
@endsection
