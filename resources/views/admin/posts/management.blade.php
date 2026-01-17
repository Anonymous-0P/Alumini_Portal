@extends('layouts.app')

@section('title', 'Post Management - Admin Panel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    <i class="fas fa-file-alt mr-2 text-blue-600"></i> Post Management
                </h1>
                <p class="text-gray-600 mt-2">Review and manage all posts created by alumni users</p>
            </div>
            <a href="{{ route('admin.posts.export', ['status' => $tab]) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <i class="fas fa-download"></i> Export
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Posts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_posts'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-hourglass-half text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_posts'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Approved</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['approved_posts'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Rejected</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['rejected_posts'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-chart-pie text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Approval Rate</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['approval_rate'] ?? 0 }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="border-b border-gray-200">
            <div class="flex">
                <a href="{{ route('admin.posts.index', ['tab' => 'pending']) }}" 
                   class="px-6 py-4 font-medium text-sm {{ $tab === 'pending' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    <i class="fas fa-hourglass-half mr-2"></i> Pending Posts ({{ $stats['pending_posts'] ?? 0 }})
                </a>
                <a href="{{ route('admin.posts.index', ['tab' => 'approved']) }}" 
                   class="px-6 py-4 font-medium text-sm {{ $tab === 'approved' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    <i class="fas fa-check-circle mr-2"></i> Approved Posts ({{ $stats['approved_posts'] ?? 0 }})
                </a>
                <a href="{{ route('admin.posts.index', ['tab' => 'rejected']) }}" 
                   class="px-6 py-4 font-medium text-sm {{ $tab === 'rejected' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    <i class="fas fa-times-circle mr-2"></i> Rejected Posts ({{ $stats['rejected_posts'] ?? 0 }})
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="p-6 border-b border-gray-200 bg-gray-50">
            <form method="GET" action="{{ route('admin.posts.index') }}" class="space-y-4">
                <input type="hidden" name="tab" value="{{ $tab }}">
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                        <input type="text" name="search" value="{{ $searchQuery }}" 
                               placeholder="Search by title, content, or user name..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Filter by User</label>
                        <select name="user" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $filterUser == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Date</label>
                        <input type="date" name="date" value="{{ $filterDate }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                            <i class="fas fa-search mr-2"></i> Filter
                        </button>
                        <a href="{{ route('admin.posts.index', ['tab' => $tab]) }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 px-4 py-2 rounded-lg font-medium text-center">
                            <i class="fas fa-redo mr-2"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Posts List -->
    <div class="space-y-4">
        @if($tab === 'pending' && $pendingPosts->count() > 0)
            @foreach($pendingPosts as $post)
                @include('admin.posts.partials.post-card', ['post' => $post, 'status' => 'pending'])
            @endforeach
            
            <!-- Pagination -->
            <div class="mt-6">
                {{ $pendingPosts->links() }}
            </div>
        @elseif($tab === 'approved' && $approvedPosts->count() > 0)
            @foreach($approvedPosts as $post)
                @include('admin.posts.partials.post-card', ['post' => $post, 'status' => 'approved'])
            @endforeach
            
            <!-- Pagination -->
            <div class="mt-6">
                {{ $approvedPosts->links() }}
            </div>
        @elseif($tab === 'rejected' && $rejectedPosts->count() > 0)
            @foreach($rejectedPosts as $post)
                @include('admin.posts.partials.post-card', ['post' => $post, 'status' => 'rejected'])
            @endforeach
            
            <!-- Pagination -->
            <div class="mt-6">
                {{ $rejectedPosts->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 text-lg">
                    @switch($tab)
                        @case('pending')
                            No pending posts to review
                            @break
                        @case('approved')
                            No approved posts
                            @break
                        @case('rejected')
                            No rejected posts
                            @break
                    @endswitch
                </p>
            </div>
        @endif
    </div>
</div>

<!-- Post Detail Modal -->
<div id="postDetailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-96 overflow-y-auto">
        <div id="postDetailContent"></div>
    </div>
</div>

<!-- Rejection Reason Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6">
            <!-- Header -->
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Reject Post</h3>
                <button type="button" onclick="closeRejectModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Warning Message -->
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-sm text-red-800">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    This action cannot be undone. The post creator will be notified.
                </p>
            </div>

            <form id="rejectForm" class="space-y-4">
                @csrf
                <input type="hidden" id="rejectPostId" name="post_id">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-comment-alt mr-1"></i> Rejection Reason
                        <span class="text-red-600">*</span>
                    </label>
                    <textarea name="reason" id="rejectionReason" rows="4" 
                              placeholder="Explain why this post is being rejected (5-500 characters)..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none"
                              required minlength="5" maxlength="500"></textarea>
                    <div class="flex justify-between items-center mt-2">
                        <p class="text-xs text-gray-500">
                            <span id="charCount">0</span>/500 characters
                        </p>
                        <p id="charWarning" class="text-xs text-red-600 hidden">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Reason too short
                        </p>
                    </div>
                </div>

                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeRejectModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 px-4 py-2 rounded-lg font-medium transition">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition">
                        <i class="fas fa-ban mr-2"></i> Reject Post
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Character counter for rejection reason
document.getElementById('rejectionReason')?.addEventListener('input', function() {
    const charCount = this.value.length;
    const charCountElement = document.getElementById('charCount');
    const charWarning = document.getElementById('charWarning');
    
    charCountElement.textContent = charCount;
    
    // Show warning if less than 5 characters
    if (charCount < 5 && charCount > 0) {
        charWarning.classList.remove('hidden');
    } else {
        charWarning.classList.add('hidden');
    }
});

// View post details
function viewPostDetails(postId) {
    fetch(`/admin/posts/${postId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('postDetailContent').innerHTML = data.html;
            document.getElementById('postDetailModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading post details');
        });
}

function closePostDetailModal() {
    document.getElementById('postDetailModal').classList.add('hidden');
}

// Approve post
function approvePost(postId) {
    if (confirm('Are you sure you want to approve this post?')) {
        fetch(`/api/posts/${postId}/approve`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toastr.success(data.message);
                setTimeout(() => location.reload(), 1500);
            } else {
                toastr.error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error('Error approving post');
        });
    }
}

// Open reject modal
function openRejectModal(postId) {
    document.getElementById('rejectPostId').value = postId;
    document.getElementById('rejectionReason').value = '';
    document.getElementById('charCount').textContent = '0';
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}

// Reject post
document.getElementById('rejectForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const postId = document.getElementById('rejectPostId').value;
    const reason = document.getElementById('rejectionReason').value;
    const submitButton = this.querySelector('button[type="submit"]');

    // Validate inputs
    if (!postId || !reason) {
        toastr.error('Please fill in all required fields');
        return;
    }

    if (reason.length < 5) {
        toastr.error('Rejection reason must be at least 5 characters');
        return;
    }

    if (reason.length > 500) {
        toastr.error('Rejection reason must not exceed 500 characters');
        return;
    }

    // Disable submit button
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Rejecting...';

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    fetch(`/api/posts/${postId}/reject`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        // Get the response text first
        return response.text().then(text => {
            console.log('Response text:', text);
            
            // Try to parse as JSON
            try {
                const data = JSON.parse(text);
                return { ok: response.ok, status: response.status, data: data };
            } catch (e) {
                console.error('Failed to parse JSON:', e);
                console.error('Response was:', text);
                return { ok: response.ok, status: response.status, error: 'Invalid JSON response', text: text };
            }
        });
    })
    .then(result => {
        if (result.error) {
            toastr.error('Server error: ' + result.error);
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fas fa-times mr-2"></i> Reject Post';
            return;
        }

        const data = result.data;
        
        if (result.ok && data.success) {
            toastr.success(data.message);
            closeRejectModal();
            // Clear form
            document.getElementById('rejectionReason').value = '';
            document.getElementById('charCount').textContent = '0';
            // Reload after delay
            setTimeout(() => location.reload(), 1500);
        } else {
            toastr.error(data.message || 'Error rejecting post');
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fas fa-times mr-2"></i> Reject Post';
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        toastr.error('Error rejecting post: ' + error.message);
        submitButton.disabled = false;
        submitButton.innerHTML = '<i class="fas fa-times mr-2"></i> Reject Post';
    });
});

// Close modals on background click
document.getElementById('postDetailModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closePostDetailModal();
    }
});

document.getElementById('rejectModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>
@endsection
