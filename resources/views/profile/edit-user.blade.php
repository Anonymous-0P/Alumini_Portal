@extends('layouts.app')

@section('title', 'Edit ' . $user->name . ' - Admin')

@section('content')
<div class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('profile.view', $user) }}" class="inline-flex items-center text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left mr-2"></i> Back to Profile
            </a>
        </div>

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex items-center gap-4">
                @if($user->profile_picture)
                    <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                         alt="{{ $user->name }}" 
                         class="w-16 h-16 rounded-full object-cover">
                @else
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-2xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Edit User Profile</h1>
                    <p class="text-gray-600">Editing: {{ $user->name }} ({{ $user->email }})</p>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <form action="{{ route('profile.update-user', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-user mr-2 text-blue-600"></i> Basic Information
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <input type="text" name="name" id="name" 
                               value="{{ old('name', $user->name) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('name') border-red-500 @enderror" 
                               required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                        <input type="email" name="email" id="email" 
                               value="{{ old('email', $user->email) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 @error('email') border-red-500 @enderror" 
                               required>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="text" name="phone" id="phone" 
                               value="{{ old('phone', $user->phone) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="usn" class="block text-sm font-medium text-gray-700 mb-1">USN / Roll Number</label>
                        <input type="text" name="usn" id="usn" 
                               value="{{ old('usn', $user->usn) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Education -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-graduation-cap mr-2 text-blue-600"></i> Education
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="department_id" class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                        <select name="department_id" id="department_id" 
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" 
                                        {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="graduation_year" class="block text-sm font-medium text-gray-700 mb-1">Graduation Year</label>
                        <input type="number" name="graduation_year" id="graduation_year" 
                               value="{{ old('graduation_year', $user->graduation_year) }}" 
                               min="1950" max="{{ date('Y') + 10 }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Career -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-briefcase mr-2 text-blue-600"></i> Career Information
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="current_position" class="block text-sm font-medium text-gray-700 mb-1">Current Position</label>
                        <input type="text" name="current_position" id="current_position" 
                               value="{{ old('current_position', $user->current_position) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="current_company" class="block text-sm font-medium text-gray-700 mb-1">Current Company</label>
                        <input type="text" name="current_company" id="current_company" 
                               value="{{ old('current_company', $user->current_company) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <input type="text" name="location" id="location" 
                               value="{{ old('location', $user->location) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                        <input type="text" name="city" id="city" 
                               value="{{ old('city', $user->city) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="md:col-span-2">
                        <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-1">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" id="linkedin_url" 
                               value="{{ old('linkedin_url', $user->linkedin_url) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                               placeholder="https://linkedin.com/in/username">
                    </div>
                </div>
            </div>

            <!-- Bio -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-align-left mr-2 text-blue-600"></i> Bio
                </h2>
                
                <div>
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">About</label>
                    <textarea name="bio" id="bio" rows="4" 
                              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                              placeholder="Write something about this user...">{{ old('bio', $user->bio) }}</textarea>
                </div>
            </div>

            <!-- Admin Controls -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                <h2 class="text-lg font-semibold text-yellow-800 mb-4 flex items-center">
                    <i class="fas fa-shield-alt mr-2"></i> Admin Controls
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="role" class="block text-sm font-medium text-yellow-700 mb-1">User Role</label>
                        <select name="role" id="role" 
                                class="w-full rounded-lg border-yellow-300 focus:border-yellow-500 focus:ring-yellow-500 bg-white">
                            <option value="alumnus" {{ old('role', $user->role) === 'alumnus' ? 'selected' : '' }}>Alumnus</option>
                            <option value="department_admin" {{ old('role', $user->role) === 'department_admin' ? 'selected' : '' }}>Department Admin</option>
                            <option value="chapter_admin" {{ old('role', $user->role) === 'chapter_admin' ? 'selected' : '' }}>Chapter Admin</option>
                            <option value="super_admin" {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-yellow-700 mb-1">Account Status</label>
                        <select name="status" id="status" 
                                class="w-full rounded-lg border-yellow-300 focus:border-yellow-500 focus:ring-yellow-500 bg-white">
                            <option value="pending" {{ old('status', $user->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ old('status', $user->status) === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ old('status', $user->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                </div>

                <p class="text-xs text-yellow-600 mt-4">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Be careful when changing role or status. These changes take effect immediately.
                </p>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('profile.view', $user) }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
