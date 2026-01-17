@extends('layouts.app')

@section('title', 'Notification Count - Alumni Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-3xl font-bold text-gray-900">Notification Count</h1>
            <div class="flex space-x-3">
                <a href="{{ route('notifications.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-list mr-2"></i>View All Notifications
                </a>
                <a href="{{ route('notifications.recent') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    <i class="fas fa-bell mr-2"></i>Recent Notifications
                </a>
            </div>
        </div>
    </div>

    <!-- Count Display -->
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-bell text-blue-600 text-3xl"></i>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Unread Notifications</h2>
        
        <div class="text-5xl font-bold {{ $count > 0 ? 'text-red-600' : 'text-green-600' }} mb-6">
            {{ $count }}
        </div>
        
        <p class="text-gray-600 mb-6">
            @if($count > 0)
                You have {{ $count }} unread notification{{ $count > 1 ? 's' : '' }}.
            @else
                You're all caught up! No unread notifications.
            @endif
        </p>
        
        @if($count > 0)
            <div>
                <button id="mark-all-read" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium">
                    <i class="fas fa-check-double mr-2"></i>Mark All as Read
                </button>
            </div>
        @endif
    </div>
</div>

@if($count > 0)
<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        <span class="text-gray-700">Processing...</span>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadingOverlay = document.getElementById('loading-overlay');
    
    // Mark all as read
    document.getElementById('mark-all-read').addEventListener('click', function() {
        loadingOverlay.classList.remove('hidden');
        loadingOverlay.classList.add('flex');

        fetch('{{ route('notifications.mark-all-read') }}', {
            method: 'POST',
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
                setTimeout(() => window.location.reload(), 1000);
            } else {
                toastr.error(data.message || 'Failed to mark all as read');
            }
        })
        .catch(error => {
            loadingOverlay.classList.add('hidden');
            loadingOverlay.classList.remove('flex');
            console.error('Error:', error);
            toastr.error('An error occurred');
        });
    });
});
</script>
@endpush
@endif
@endsection
