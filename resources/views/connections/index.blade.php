@extends('layouts.app')

@section('title', 'My Connections - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Connections</h1>
        <p class="mt-2 text-gray-600">Manage your network connections with fellow alumni</p>
    </div>

    <!-- Tabs -->
    <div class="mb-8" x-data="{ activeTab: 'connections' }">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
                <button @click="activeTab = 'connections'" 
                        :class="{ 'border-blue-500 text-blue-600': activeTab === 'connections', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'connections' }"
                        class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                    My Connections
                </button>
                <button @click="activeTab = 'pending'" 
                        :class="{ 'border-blue-500 text-blue-600': activeTab === 'pending', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'pending' }"
                        class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                    Pending Requests 
                    @if(count($pendingRequests) > 0)
                        <span class="ml-1 bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ count($pendingRequests) }}</span>
                    @endif
                </button>
                <button @click="activeTab = 'sent'" 
                        :class="{ 'border-blue-500 text-blue-600': activeTab === 'sent', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'sent' }"
                        class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                    Sent Requests
                    @if(count($sentRequests) > 0)
                        <span class="ml-1 bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ count($sentRequests) }}</span>
                    @endif
                </button>
            </nav>
        </div>

        <!-- My Connections Tab -->
        <div x-show="activeTab === 'connections'" class="mt-6">
            @if(count($connections) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($connections as $connection)
                        @php
                            $connectedUser = $connection->requester_id == Auth::id() ? $connection->receiver : $connection->requester;
                        @endphp
                        <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow duration-200">
                            <div class="p-6">
                                <div class="flex items-center mb-4">
                                    <div class="w-16 h-16 rounded-full flex items-center justify-center overflow-hidden">
                                        @if($connectedUser->profile_picture)
                                            <img src="{{ asset('storage/' . $connectedUser->profile_picture) }}" alt="{{ $connectedUser->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-bold">
                                                {{ strtoupper(substr($connectedUser->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $connectedUser->name }}</h3>
                                        <p class="text-sm text-gray-600">
                                            @if($connectedUser->graduation_year)
                                                Class of {{ $connectedUser->graduation_year }}
                                            @else
                                                Alumni
                                            @endif
                                        </p>
                                        <p class="text-sm text-blue-600">{{ $connectedUser->department->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                <div class="space-y-2 mb-4">
                                    @if($connectedUser->current_position || $connectedUser->current_company)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-briefcase w-4 mr-2"></i>
                                            <span>
                                                @if($connectedUser->current_position && $connectedUser->current_company)
                                                    {{ $connectedUser->current_position }} at {{ $connectedUser->current_company }}
                                                @elseif($connectedUser->current_position)
                                                    {{ $connectedUser->current_position }}
                                                @else
                                                    {{ $connectedUser->current_company }}
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                    
                                    @if($connectedUser->location)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                                            <span>{{ $connectedUser->location }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-calendar-check w-4 mr-2"></i>
                                        <span>Connected {{ $connection->accepted_at->diffForHumans() }}</span>
                                    </div>
                                </div>

                                <div class="flex space-x-2">
                                    <a href="mailto:{{ $connectedUser->email }}" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 text-center">
                                        <i class="fas fa-envelope mr-1"></i> Message
                                    </a>
                                    <a href="{{ route('profile.show') }}" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-lg shadow">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-friends text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">No connections yet</h3>
                    <p class="text-gray-500 mb-4">Start building your network by connecting with fellow alumni.</p>
                    <a href="{{ route('directory.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                        <i class="fas fa-search mr-2"></i>Browse Alumni Directory
                    </a>
                </div>
            @endif
        </div>

        <!-- Pending Requests Tab -->
        <div x-show="activeTab === 'pending'" class="mt-6">
            @if(count($pendingRequests) > 0)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <ul class="divide-y divide-gray-200">
                        @foreach($pendingRequests as $request)
                            <li class="p-4 hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-full flex items-center justify-center overflow-hidden">
                                            @if($request->requester->profile_picture)
                                                <img src="{{ asset('storage/' . $request->requester->profile_picture) }}" alt="{{ $request->requester->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-lg font-bold">
                                                    {{ strtoupper(substr($request->requester->name, 0, 2)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="text-sm font-medium text-gray-900">{{ $request->requester->name }}</h4>
                                            <p class="text-xs text-gray-500">
                                                @if($request->requester->current_position && $request->requester->current_company)
                                                    {{ $request->requester->current_position }} at {{ $request->requester->current_company }}
                                                @elseif($request->requester->current_position)
                                                    {{ $request->requester->current_position }}
                                                @elseif($request->requester->current_company)
                                                    {{ $request->requester->current_company }}
                                                @else
                                                    {{ $request->requester->department->name ?? 'Alumni' }}
                                                @endif
                                            </p>
                                            <p class="text-xs text-gray-400">{{ $request->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 accept-request" data-connection-id="{{ $request->id }}">
                                            <i class="fas fa-check mr-1"></i>Accept
                                        </button>
                                        <button class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 reject-request" data-connection-id="{{ $request->id }}">
                                            <i class="fas fa-times mr-1"></i>Reject
                                        </button>
                                    </div>
                                </div>
                                @if($request->message)
                                    <div class="mt-2 ml-16 p-3 bg-gray-50 rounded-md text-sm text-gray-700">
                                        "{{ $request->message }}"
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-lg shadow">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">No pending requests</h3>
                    <p class="text-gray-500">You don't have any connection requests to review at the moment.</p>
                </div>
            @endif
        </div>

        <!-- Sent Requests Tab -->
        <div x-show="activeTab === 'sent'" class="mt-6">
            @if(count($sentRequests) > 0)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <ul class="divide-y divide-gray-200">
                        @foreach($sentRequests as $request)
                            <li class="p-4 hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-12 h-12 rounded-full flex items-center justify-center overflow-hidden">
                                            @if($request->receiver->profile_picture)
                                                <img src="{{ asset('storage/' . $request->receiver->profile_picture) }}" alt="{{ $request->receiver->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-lg font-bold">
                                                    {{ strtoupper(substr($request->receiver->name, 0, 2)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="text-sm font-medium text-gray-900">{{ $request->receiver->name }}</h4>
                                            <p class="text-xs text-gray-500">
                                                @if($request->receiver->current_position && $request->receiver->current_company)
                                                    {{ $request->receiver->current_position }} at {{ $request->receiver->current_company }}
                                                @elseif($request->receiver->current_position)
                                                    {{ $request->receiver->current_position }}
                                                @elseif($request->receiver->current_company)
                                                    {{ $request->receiver->current_company }}
                                                @else
                                                    {{ $request->receiver->department->name ?? 'Alumni' }}
                                                @endif
                                            </p>
                                            <p class="text-xs text-gray-400">Sent {{ $request->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i> Pending
                                        </span>
                                    </div>
                                </div>
                                @if($request->message)
                                    <div class="mt-2 ml-16 p-3 bg-gray-50 rounded-md text-sm text-gray-700">
                                        "{{ $request->message }}"
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-lg shadow">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-paper-plane text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">No sent requests</h3>
                    <p class="text-gray-500 mb-4">You haven't sent any connection requests yet.</p>
                    <a href="{{ route('directory.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                        <i class="fas fa-search mr-2"></i>Browse Alumni Directory
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle accept connection request
        document.querySelectorAll('.accept-request').forEach(button => {
            button.addEventListener('click', function() {
                const connectionId = this.getAttribute('data-connection-id');
                
                fetch(`/connections/${connectionId}/accept`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the request from the list
                        const listItem = this.closest('li');
                        listItem.classList.add('bg-green-50');
                        listItem.innerHTML = `
                            <div class="p-4 text-center">
                                <p class="text-green-600"><i class="fas fa-check-circle mr-2"></i>Connection request accepted!</p>
                                <p class="text-sm text-gray-500 mt-1">Refreshing page...</p>
                            </div>
                        `;
                        
                        // Reload the page after a short delay
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                        
                        // Show toast notification
                        if (window.toastr) {
                            toastr.success('Connection request accepted');
                        }
                    } else {
                        // Show error message
                        if (window.toastr) {
                            toastr.error(data.message || 'Failed to accept connection request');
                        } else {
                            alert(data.message || 'Failed to accept connection request');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (window.toastr) {
                        toastr.error('An error occurred while processing the request');
                    } else {
                        alert('An error occurred while processing the request');
                    }
                });
            });
        });
        
        // Handle reject connection request
        document.querySelectorAll('.reject-request').forEach(button => {
            button.addEventListener('click', function() {
                const connectionId = this.getAttribute('data-connection-id');
                
                fetch(`/connections/${connectionId}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the request from the list
                        const listItem = this.closest('li');
                        listItem.classList.add('bg-red-50');
                        listItem.innerHTML = `
                            <div class="p-4 text-center">
                                <p class="text-red-600"><i class="fas fa-times-circle mr-2"></i>Connection request rejected</p>
                                <p class="text-sm text-gray-500 mt-1">Refreshing page...</p>
                            </div>
                        `;
                        
                        // Reload the page after a short delay
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                        
                        // Show toast notification
                        if (window.toastr) {
                            toastr.success('Connection request rejected');
                        }
                    } else {
                        // Show error message
                        if (window.toastr) {
                            toastr.error(data.message || 'Failed to reject connection request');
                        } else {
                            alert(data.message || 'Failed to reject connection request');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (window.toastr) {
                        toastr.error('An error occurred while processing the request');
                    } else {
                        alert('An error occurred while processing the request');
                    }
                });
            });
        });
    });
</script>
@endsection
