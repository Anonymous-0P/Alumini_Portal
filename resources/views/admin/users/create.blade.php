@extends('layouts.app')

@section('title', 'Add New User - Alumni Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Add New User</h1>
            <p class="mt-2 text-gray-600">Create a new user account with appropriate permissions</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Users
            </a>
        </div>
    </div>

    <!-- Create Form -->
    <div class="bg-white rounded-lg shadow">
        <form id="create-user-form" class="space-y-6 p-6">
            @csrf
            
            <!-- Basic Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="name" name="name" required
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="name-error"></div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" required
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="email-error"></div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                        <input type="password" id="password" name="password" required
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="password-error"></div>
                        <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="password_confirmation-error"></div>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="phone-error"></div>
                    </div>

                    <div>
                        <label for="usn" class="block text-sm font-medium text-gray-700 mb-2">USN</label>
                        <input type="text" id="usn" name="usn"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="usn-error"></div>
                        <p class="text-xs text-gray-500 mt-1">University Seat Number (if applicable)</p>
                    </div>
                </div>
            </div>

            <!-- Role and Department -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Role & Department</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                        <select id="role" name="role" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Role</option>
                            @foreach($roles as $roleOption)
                                <option value="{{ $roleOption }}">{{ ucfirst(str_replace('_', ' ', $roleOption)) }}</option>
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
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="department_id-error"></div>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Academic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="graduation_year" class="block text-sm font-medium text-gray-700 mb-2">Graduation Year</label>
                        <select id="graduation_year" name="graduation_year"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Year</option>
                            @for($year = date('Y') + 5; $year >= 1950; $year--)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="graduation_year-error"></div>
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Current Location</label>
                        <input type="text" id="location" name="location"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="location-error"></div>
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Professional Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="current_company" class="block text-sm font-medium text-gray-700 mb-2">Current Company</label>
                        <input type="text" id="current_company" name="current_company"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="current_company-error"></div>
                    </div>

                    <div>
                        <label for="current_position" class="block text-sm font-medium text-gray-700 mb-2">Current Position</label>
                        <input type="text" id="current_position" name="current_position"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="error-message text-red-600 text-sm mt-1 hidden" id="current_position-error"></div>
                    </div>
                </div>
            </div>

            <!-- Social Links -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">Social Links</h3>
                <div>
                    <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-2">LinkedIn Profile URL</label>
                    <input type="url" id="linkedin_url" name="linkedin_url"
                           placeholder="https://linkedin.com/in/username"
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="error-message text-red-600 text-sm mt-1 hidden" id="linkedin_url-error"></div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.users.index') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-md text-sm font-medium">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-plus mr-2"></i>Create User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        <span class="text-gray-700">Creating user...</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('create-user-form');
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
        fetch(`{{ route('admin.users.store') }}`, {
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
                showNotification(data.message, 'success');
                // Redirect to users list after a delay
                setTimeout(() => {
                    window.location.href = '{{ route('admin.users.index') }}';
                }, 2000);
            } else {
                if (data.errors) {
                    displayErrors(data.errors);
                } else {
                    showNotification(data.message || 'An error occurred while creating the user.', 'error');
                }
            }
        })
        .catch(error => {
            loadingOverlay.classList.add('hidden');
            loadingOverlay.classList.remove('flex');
            console.error('Error:', error);
            showNotification('An error occurred while creating the user.', 'error');
        });
    });

    // Password confirmation validation
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    
    passwordConfirmation.addEventListener('input', function() {
        if (password.value !== passwordConfirmation.value) {
            passwordConfirmation.classList.remove('border-gray-300');
            passwordConfirmation.classList.add('border-red-500');
        } else {
            passwordConfirmation.classList.remove('border-red-500');
            passwordConfirmation.classList.add('border-gray-300');
        }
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

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-md shadow-lg max-w-sm ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        'bg-blue-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${
                type === 'success' ? 'fa-check-circle' :
                type === 'error' ? 'fa-exclamation-circle' :
                'fa-info-circle'
            } mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}
</script>
@endpush
