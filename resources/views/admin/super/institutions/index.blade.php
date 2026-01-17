@extends('layouts.app')

@section('title', 'Manage Institutions - Super Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Institution Management</h1>
            <p class="mt-2 text-gray-600">Manage all institutions in the alumni portal system</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.super.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
            <a href="{{ route('admin.institutions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-plus mr-2"></i>Add Institution
            </a>
        </div>
    </div>


    <!-- Institutions Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">All Institutions</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ $institutions->total() }} institutions found</p>
        </div>

        @if($institutions->count() > 0)
            <ul class="divide-y divide-gray-200">
                @foreach($institutions as $institution)
                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-lg mr-4">
                                    @if($institution->brand_logo)
                                        <img src="{{ $institution->logo_url }}" alt="{{ $institution->name }} Logo" class="w-14 h-14 object-contain rounded-lg">
                                    @else
                                        {{ strtoupper(substr($institution->name, 0, 3)) }}
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-lg font-medium text-gray-900">{{ $institution->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $institution->subdomain }}.alumni-portal.com</p>
                                    <div class="flex items-center mt-2 space-x-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-circle mr-1 text-xs"></i>Active
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            <i class="fas fa-users mr-1"></i>{{ $institution->users->count() }} users
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            <i class="fas fa-building mr-1"></i>{{ $institution->departments->count() }} departments
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            <i class="fas fa-calendar mr-1"></i>Created {{ $institution->created_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.institutions.show', $institution) }}" 
                                   class="bg-green-100 hover:bg-green-200 text-green-800 px-3 py-1 rounded text-sm font-medium" 
                                   title="View Details">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                                <a href="{{ route('admin.institutions.edit', $institution) }}" 
                                   class="bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-1 rounded text-sm font-medium" 
                                   title="Edit Institution">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <form action="{{ route('admin.institutions.destroy', $institution) }}" method="POST" class="inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this institution? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-100 hover:bg-red-200 text-red-800 px-3 py-1 rounded text-sm font-medium" 
                                            title="Delete Institution">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <!-- Pagination -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $institutions->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-university text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-medium text-gray-900 mb-2">No institutions found</h3>
                <p class="text-gray-500 mb-6">Get started by creating your first institution in the system.</p>
                <a href="{{ route('admin.institutions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md text-sm font-medium">
                    <i class="fas fa-plus mr-2"></i>Add First Institution
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
