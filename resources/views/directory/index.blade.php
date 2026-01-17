@extends('layouts.app')

@section('title', 'Alumni Directory - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Alumni Directory</h1>
        <p class="mt-2 text-gray-600">Connect with fellow alumni from your institution</p>
    </div>

    <!-- Search and Filters -->
    <form method="GET" action="{{ route('directory.index') }}" class="bg-white rounded-lg shadow mb-8" x-data="{ filtersOpen: false }">
        <div class="p-6">
            <!-- Search Bar -->
            <div class="flex flex-col lg:flex-row gap-4 mb-4">
                <div class="flex-1">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="{{ $request->search }}"
                               placeholder="Search by name, company, or position..." 
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <button type="button" @click="filtersOpen = !filtersOpen" 
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-filter mr-2"></i>
                    Filters
                    <i class="fas fa-chevron-down ml-2 transition-transform" :class="{ 'rotate-180': filtersOpen }"></i>
                </button>
            </div>

            <!-- Advanced Filters -->
            <div x-show="filtersOpen" x-transition class="border-t border-gray-200 pt-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Graduation Year</label>
                        <select name="graduation_year" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Years</option>
                            @foreach($graduationYears as $year)
                                <option value="{{ $year }}" {{ $request->graduation_year == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select name="department_id" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ $request->department_id == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <select name="location" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Locations</option>
                            @foreach($locations as $location)
                                <option value="{{ $location }}" {{ $request->location == $location ? 'selected' : '' }}>
                                    {{ $location }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Company</label>
                        <input type="text" 
                               name="company" 
                               value="{{ $request->company }}"
                               placeholder="Search by company..."
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="mt-4 flex justify-between">
                    <a href="{{ route('directory.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear all filters</a>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                        Apply Filters
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Results Summary -->
    <div class="flex justify-between items-center mb-6">
        <p class="text-gray-600">
            Showing <span class="font-medium">{{ $users->count() }}</span> of <span class="font-medium">{{ $users->total() }}</span> alumni
        </p>
        <form method="GET" action="{{ route('directory.index') }}" class="flex items-center space-x-4">
            <!-- Preserve current search and filter parameters -->
            @foreach($request->except(['sort', 'order']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            
            <label class="text-sm text-gray-700">Sort by:</label>
            <select name="sort" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="name" {{ $request->sort == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                <option value="graduation_year" {{ $request->sort == 'graduation_year' ? 'selected' : '' }}>Graduation Year</option>
                <option value="created_at" {{ $request->sort == 'created_at' ? 'selected' : '' }}>Recently Joined</option>
                <option value="location" {{ $request->sort == 'location' ? 'selected' : '' }}>Location</option>
            </select>
        </form>
    </div>

    <!-- Alumni Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($users as $user)
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow duration-200">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center overflow-hidden">
                            @if($user->profile_picture)
                                <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-bold">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-600">
                                @if($user->graduation_year)
                                    Class of {{ $user->graduation_year }}
                                @else
                                    Alumni
                                @endif
                            </p>
                            <p class="text-sm text-blue-600">{{ $user->department->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        @if($user->current_position || $user->current_company)
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-briefcase w-4 mr-2"></i>
                                <span>
                                    @if($user->current_position && $user->current_company)
                                        {{ $user->current_position }} at {{ $user->current_company }}
                                    @elseif($user->current_position)
                                        {{ $user->current_position }}
                                    @else
                                        {{ $user->current_company }}
                                    @endif
                                </span>
                            </div>
                        @endif
                        
                        @if($user->location)
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-map-marker-alt w-4 mr-2"></i>
                                <span>{{ $user->location }}</span>
                            </div>
                        @endif
                        
                        @if($user->usn)
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-id-card w-4 mr-2"></i>
                                <span>{{ $user->usn }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Skills/Tags placeholder - can be expanded later -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        @if($user->current_company)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ Str::limit($user->current_company, 15) }}
                            </span>
                        @endif
                        @if($user->department)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ $user->department->code ?? $user->department->name }}
                            </span>
                        @endif
                        @if($user->graduation_year)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                {{ $user->graduation_year }}
                            </span>
                        @endif
                    </div>

                    <div class="flex space-x-2">
                        @if(Auth::id() != $user->id)
                            @if(in_array($user->id, $connectionIds))
                                <!-- Already connected -->
                                <button class="flex-1 bg-green-600 text-white px-3 py-2 rounded-md text-sm font-medium cursor-default">
                                    <i class="fas fa-check mr-1"></i> Connected
                                </button>
                            @elseif(in_array($user->id, $pendingRequestIds))
                                <!-- Request pending -->
                                <button class="flex-1 bg-yellow-600 text-white px-3 py-2 rounded-md text-sm font-medium cursor-default">
                                    <i class="fas fa-clock mr-1"></i> Request Sent
                                </button>
                            @elseif(in_array($user->id, $receivedRequestIds))
                                <!-- Received request -->
                                <button class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700" 
                                        onclick="window.location.href='{{ route('connections.index') }}'">
                                    <i class="fas fa-user-plus mr-1"></i> Accept Request
                                </button>
                            @else
                                <!-- Send connection request -->
                                <button class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-blue-700 send-connection-request"
                                        data-user-id="{{ $user->id }}" 
                                        data-user-name="{{ $user->name }}">
                                    <i class="fas fa-user-plus mr-1"></i> Connect
                                </button>
                            @endif
                        @else
                            <!-- It's the current user -->
                            <a href="{{ route('profile.show') }}" class="flex-1 bg-gray-600 text-white px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-700 text-center">
                                <i class="fas fa-user mr-1"></i> Your Profile
                            </a>
                        @endif
                        <a href="{{ route('profile.view', $user) }}" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" title="View Profile">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-medium text-gray-900 mb-2">No alumni found</h3>
                <p class="text-gray-500 mb-4">Try adjusting your search criteria or filters.</p>
                <a href="{{ route('directory.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    Clear Filters
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
        <div class="mt-8">
            {{ $users->links() }}
        </div>
    @endif
</div>
</div>

<!-- Connection Request Modal -->
<div id="connection-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900">Connect with <span id="connection-user-name"></span></h3>
            <button id="close-modal" class="text-gray-400 hover:text-gray-500">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="connection-form">
            <div class="mb-4">
                <label for="connection-message" class="block text-sm font-medium text-gray-700 mb-1">Message (optional)</label>
                <textarea id="connection-message" name="message" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Add a personal message to your connection request..."></textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" id="cancel-connection" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                <button type="submit" id="send-connection" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">Send Request</button>
            </div>
            <input type="hidden" id="receiver-id" name="receiver_id" value="">
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Directory page JavaScript loaded');
        
        const modal = document.getElementById('connection-modal');
        const closeModal = document.getElementById('close-modal');
        const cancelConnection = document.getElementById('cancel-connection');
        const connectionForm = document.getElementById('connection-form');
        const receiverIdInput = document.getElementById('receiver-id');
        const userNameSpan = document.getElementById('connection-user-name');
        const connectionButtons = document.querySelectorAll('.send-connection-request');
        
        console.log('Found elements:', {
            modal: !!modal,
            closeModal: !!closeModal,
            cancelConnection: !!cancelConnection,
            connectionForm: !!connectionForm,
            receiverIdInput: !!receiverIdInput,
            userNameSpan: !!userNameSpan,
            connectionButtonsCount: connectionButtons.length
        });
        
        if (connectionButtons.length === 0) {
            console.warn('No connection buttons found! Looking for elements with class "send-connection-request"');
            const allButtons = document.querySelectorAll('button');
            console.log('All buttons on page:', allButtons.length);
            allButtons.forEach((btn, index) => {
                console.log(`Button ${index}:`, btn.className, btn.textContent.trim());
            });
        }
        
        // Open modal when clicking connect button
        connectionButtons.forEach((button, index) => {
            console.log(`Setting up event listener for button ${index}:`, button);
            
            button.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Connect button clicked!', this);
                
                const userId = this.getAttribute('data-user-id');
                const userName = this.getAttribute('data-user-name');
                
                console.log('User data:', { userId, userName });
                
                if (!modal) {
                    console.error('Modal not found!');
                    alert('Error: Connection modal not found');
                    return;
                }
                
                if (!receiverIdInput || !userNameSpan) {
                    console.error('Modal elements not found!', { receiverIdInput: !!receiverIdInput, userNameSpan: !!userNameSpan });
                    alert('Error: Modal form elements not found');
                    return;
                }
                
                receiverIdInput.value = userId;
                userNameSpan.textContent = userName;
                modal.classList.remove('hidden');
                
                console.log('Modal opened successfully');
            });
        });
        
        // Close modal functions
        function hideModal() {
            if (modal) {
                modal.classList.add('hidden');
            }
            if (connectionForm) {
                connectionForm.reset();
            }
        }
        
        if (closeModal) {
            closeModal.addEventListener('click', hideModal);
        }
        
        if (cancelConnection) {
            cancelConnection.addEventListener('click', hideModal);
        }
        
        // Close modal when clicking outside
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    hideModal();
                }
            });
        }
        
        // Handle form submission
        if (connectionForm) {
            connectionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const receiverId = receiverIdInput.value;
            const message = document.getElementById('connection-message').value;
            
            console.log('Sending connection request to user:', receiverId);
            console.log('Message:', message);
            
            // Disable submit button to prevent double submission
            const submitButton = document.getElementById('send-connection');
            const originalText = submitButton.innerHTML;
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Sending...';
            
            // Send AJAX request
            fetch('{{ route("connections.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    receiver_id: receiverId,
                    message: message
                })
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                
                // Re-enable submit button
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
                
                if (data.success) {
                    // Show success message
                    hideModal();
                    
                    // Update UI to show pending request
                    const button = document.querySelector(`.send-connection-request[data-user-id="${receiverId}"]`);
                    if (button) {
                        button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                        button.classList.add('bg-yellow-600', 'cursor-default');
                        button.innerHTML = '<i class="fas fa-clock mr-1"></i> Request Sent';
                        button.disabled = true;
                        button.classList.remove('send-connection-request');
                    }
                    
                    // Show toast notification
                    if (window.toastr) {
                        toastr.success('Connection request sent successfully! The user will be notified.');
                    } else {
                        alert('Connection request sent successfully! The user will be notified.');
                    }
                } else {
                    // Show error message
                    console.error('Request failed:', data.message);
                    if (window.toastr) {
                        toastr.error(data.message || 'Failed to send connection request');
                    } else {
                        alert(data.message || 'Failed to send connection request');
                    }
                }
            })
            .catch(error => {
                console.error('Connection request error:', error);
                
                // Re-enable submit button
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
                
                if (window.toastr) {
                    toastr.error('An error occurred while sending the connection request. Please try again.');
                } else {
                    alert('An error occurred while sending the connection request. Please try again.');
                }
            });
        });
        }
    });
</script>
@endsection
