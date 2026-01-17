<div class="bg-white rounded-lg shadow hover:shadow-lg transition">
    <div class="p-6">
        <!-- Header -->
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-start gap-4 flex-1">
                <!-- User Avatar -->
                @if($post->user->profile_picture)
                    <img src="{{ asset('storage/' . $post->user->profile_picture) }}" 
                         alt="{{ $post->user->name }}" 
                         class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                @else
                    <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold flex-shrink-0">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                @endif

                <!-- User Info -->
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900">{{ $post->user->name }}</h3>
                    <p class="text-xs text-gray-500">
                        <i class="fas fa-envelope mr-1"></i> {{ $post->user->email }}
                    </p>
                </div>
            </div>

            <!-- Status Badge -->
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium"
                :class="{
                    'bg-yellow-100 text-yellow-800': '{{ $status }}' === 'pending',
                    'bg-green-100 text-green-800': '{{ $status }}' === 'approved',
                    'bg-red-100 text-red-800': '{{ $status }}' === 'rejected'
                }">
                <i class="fas mr-1"
                    :class="{
                        'fa-hourglass-half': '{{ $status }}' === 'pending',
                        'fa-check-circle': '{{ $status }}' === 'approved',
                        'fa-times-circle': '{{ $status }}' === 'rejected'
                    }"></i>
                {{ ucfirst($status) }}
            </span>
        </div>

        <!-- Post Title -->
        @if($post->title)
            <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $post->title }}</h4>
        @endif

        <!-- Post Content Preview -->
        <p class="text-gray-700 mb-4 line-clamp-3">{{ $post->content }}</p>

        <!-- Post Image -->
        @if($post->image_path)
            <div class="mb-4 rounded-lg overflow-hidden h-48">
                <img src="{{ asset('storage/' . $post->image_path) }}" 
                     alt="Post image" 
                     class="w-full h-full object-cover">
            </div>
        @endif

        <!-- Metadata -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 pb-4 border-b border-gray-200 text-sm">
            <div>
                <p class="text-gray-500">Created</p>
                <p class="font-medium text-gray-900">{{ $post->created_at->format('M d, Y') }}</p>
                <p class="text-xs text-gray-500">{{ $post->created_at->format('H:i') }}</p>
            </div>

            @if($status === 'approved' && $post->approved_at)
                <div>
                    <p class="text-gray-500">Approved</p>
                    <p class="font-medium text-gray-900">{{ $post->approved_at->format('M d, Y') }}</p>
                    <p class="text-xs text-gray-500">{{ $post->approved_at->format('H:i') }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Approved By</p>
                    <p class="font-medium text-gray-900">{{ $post->approvedBy?->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Time to Approve</p>
                    <p class="font-medium text-gray-900">
                        {{ $post->created_at->diffInHours($post->approved_at) }} hours
                    </p>
                </div>
            @elseif($status === 'rejected' && $post->rejected_at)
                <div>
                    <p class="text-gray-500">Rejected</p>
                    <p class="font-medium text-gray-900">{{ $post->rejected_at->format('M d, Y') }}</p>
                    <p class="text-xs text-gray-500">{{ $post->rejected_at->format('H:i') }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Rejected By</p>
                    <p class="font-medium text-gray-900">{{ $post->approvedBy?->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Time to Reject</p>
                    <p class="font-medium text-gray-900">
                        {{ $post->created_at->diffInHours($post->rejected_at) }} hours
                    </p>
                </div>
            @else
                <div>
                    <p class="text-gray-500">Pending For</p>
                    <p class="font-medium text-gray-900">{{ $post->created_at->diffInHours(now()) }} hours</p>
                </div>

                <div colspan="2">
                    <p class="text-gray-500">Status</p>
                    <p class="font-medium text-yellow-600">Awaiting Review</p>
                </div>
            @endif
        </div>

        <!-- Rejection Reason (if rejected) -->
        @if($status === 'rejected' && $post->rejected_reason)
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-sm font-medium text-red-900 mb-1">Rejection Reason:</p>
                <p class="text-sm text-red-800">{{ $post->rejected_reason }}</p>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex gap-2">
            <button onclick="viewPostDetails({{ $post->id }})" 
                    class="flex-1 bg-blue-100 hover:bg-blue-200 text-blue-800 px-4 py-2 rounded-lg font-medium text-sm transition">
                <i class="fas fa-eye mr-2"></i> View Full Post
            </button>

            @if($status === 'pending')
                <button onclick="approvePost({{ $post->id }})" 
                        class="flex-1 bg-green-100 hover:bg-green-200 text-green-800 px-4 py-2 rounded-lg font-medium text-sm transition">
                    <i class="fas fa-check mr-2"></i> Approve
                </button>

                <button onclick="openRejectModal({{ $post->id }})" 
                        class="flex-1 bg-red-100 hover:bg-red-200 text-red-800 px-4 py-2 rounded-lg font-medium text-sm transition">
                    <i class="fas fa-times mr-2"></i> Reject
                </button>
            @endif
        </div>
    </div>
</div>
