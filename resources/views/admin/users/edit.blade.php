@extends('layouts.app')

@section('title', 'Edit User - Alumni Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit User</h1>
            <p class="mt-2 text-gray-600">Update user information and permissions</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Users
            </a>
            <a href="{{ route('admin.users.show', $user) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-eye mr-2"></i>View Profile
            </a>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center">
                <div class="w-12 h-12 {{ $user->profile_picture ? '' : 'bg-blue-600' }} rounded-full flex items-center justify-center text-white text-lg font-bold">
                    @if($user->profile_picture)
                        <img src="{{ $user->profile_picture }}" alt="{{ $user->name }}" class="w-12 h-12 rounded-full">
                    @else
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    @endif
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    @if($user->usn)
                        <p class="text-xs text-gray-400">USN: {{ $user->usn }}</p>
                    @endif
                </div>
                <div class="ml-auto">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                        @if($user->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($user->status === 'approved') bg-green-100 text-green-800
                        @elseif($user->status === 'rejected') bg-red-100 text-red-800
                        @elseif($user->status === 'suspended') bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="bg-white rounded-lg shadow">

        <form id="edit-user-form" action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6 p-6">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="name-error"></div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="email-error"></div>
                </div>

                <div>
                    <label for="usn" class="block text-sm font-medium text-gray-700 mb-2">USN</label>
                    <input type="text" id="usn" name="usn" value="{{ old('usn', $user->usn) }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="usn-error"></div>
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="phone-error"></div>
                </div>
            </div>

            <!-- Role and Department -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                    <select id="role" name="role" required
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @foreach($roles as $roleOption)
                            <option value="{{ $roleOption }}" {{ old('role', $user->role) === $roleOption ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $roleOption)) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="role-error"></div>
                </div>

                <div>
                    <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Department *</label>
                    <select id="department_id" name="department_id" required
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="department_id-error"></div>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select id="status" name="status" required
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="pending" {{ old('status', $user->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ old('status', $user->status) === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ old('status', $user->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="status-error"></div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="graduation_year" class="block text-sm font-medium text-gray-700 mb-2">Graduation Year</label>
                    <select id="graduation_year" name="graduation_year"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Year</option>
                        @for($year = date('Y') + 5; $year >= 1950; $year--)
                            <option value="{{ $year }}" {{ $user->graduation_year == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="graduation_year-error"></div>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Current Location</label>
                    <input type="text" id="location" name="location" value="{{ $user->location }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="location-error"></div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="current_company" class="block text-sm font-medium text-gray-700 mb-2">Current Company</label>
                    <input type="text" id="current_company" name="current_company" value="{{ $user->current_company }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="current_company-error"></div>
                </div>

                <div>
                    <label for="current_position" class="block text-sm font-medium text-gray-700 mb-2">Current Position</label>
                    <input type="text" id="current_position" name="current_position" value="{{ $user->current_position }}"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="current_position-error"></div>
                </div>
            </div>

            <!-- Social Links -->
            <div>
                <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-2">LinkedIn Profile URL</label>
                <input type="url" id="linkedin_url" name="linkedin_url" value="{{ $user->linkedin_url }}"
                       placeholder="https://linkedin.com/in/username"
                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <div class="error-message text-red-600 text-sm mt-1 hidden" id="linkedin_url-error"></div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.users.index') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-md text-sm font-medium">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-save mr-2"></i>Update User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        <span class="text-gray-700">Updating user...</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('edit-user-form');
    const loadingOverlay = document.getElementById('loading-overlay');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Clear previous errors
        clearErrors();
        
        // Show loading
        loadingOverlay.classList.remove('hidden');
        loadingOverlay.classList.add('flex');
        
        // Prepare form data
        const formData = new FormData(form);
        
        // Submit form
        fetch(`{{ route('admin.users.update', $user) }}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            loadingOverlay.classList.add('hidden');
            loadingOverlay.classList.remove('flex');
            
            if (data.success) {
                toastr.success(data.message);
                // Redirect to users list immediately or after a short delay
                setTimeout(() => {
                    window.location.href = data.redirect_url || '{{ route('admin.users.index') }}';
                }, 1500);
            } else {
                if (data.errors) {
                    displayErrors(data.errors);
                } else {
                    toastr.error(data.message || 'An error occurred while updating the user.');
                }
            }
        })
        .catch(error => {
            loadingOverlay.classList.add('hidden');
            loadingOverlay.classList.remove('flex');
            console.error('Error:', error);
            toastr.error('An error occurred while updating the user.');
        });
    });
});

function clearErrors() {
    document.querySelectorAll('.error-message').forEach(element => {
        element.classList.add('hidden');
        element.textContent = '';
    });
    
    document.querySelectorAll('.border-red-500').forEach(element => {
        element.classList.remove('border-red-500');
        element.classList.add('border-gray-300');
    });
}

function displayErrors(errors) {
    Object.keys(errors).forEach(field => {
        const errorElement = document.getElementById(`${field}-error`);
        const inputElement = document.getElementById(field);
        
        if (errorElement && inputElement) {
            errorElement.textContent = errors[field][0];
            errorElement.classList.remove('hidden');
            inputElement.classList.remove('border-gray-300');
            inputElement.classList.add('border-red-500');
        }
    });
}

</script>
@endpush
