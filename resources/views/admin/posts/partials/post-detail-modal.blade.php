<div class="p-6">
    <!-- Header -->
    <div class="flex items-start justify-between mb-6 pb-6 border-b border-gray-200">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $post->title ?? 'Untitled Post' }}</h2>
            <p class="text-gray-600 mt-2">
                <i class="fas fa-user mr-2"></i> By {{ $post->user->name }}
            </p>
        </div>
        <button onclick="closePostDetailModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Post Content -->
    <div class="mb-6">
        <h3 class="font-semibold text-gray-900 mb-3">Post Content</h3>
        <div class="bg-gray-50 p-4 rounded-lg text-gray-700 whitespace-pre-wrap">
            {{ $post->content }}
        </div>
    </div>

    <!-- Post Image -->
    @if($post->image_path)
        <div class="mb-6">
            <h3 class="font-semibold text-gray-900 mb-3">Post Image</h3>
            <img src="{{ asset('storage/' . $post->image_path) }}" 
                 alt="Post image" 
                 class="w-full rounded-lg max-h-96 object-cover">
        </div>
    @endif

    <!-- Post Metadata -->
    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
        <h3 class="font-semibold text-gray-900 mb-3">Post Information</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-600">Status</p>
                <p class="font-medium text-gray-900">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                        :class="{
                            'bg-yellow-100 text-yellow-800': '{{ $post->status }}' === 'pending',
                            'bg-green-100 text-green-800': '{{ $post->status }}' === 'approved',
                            'bg-red-100 text-red-800': '{{ $post->status }}' === 'rejected'
                        }">
                        {{ ucfirst($post->status) }}
                    </span>
                </p>
            </div>

            <div>
                <p class="text-gray-600">Created</p>
                <p class="font-medium text-gray-900">{{ $post->created_at->format('M d, Y H:i') }}</p>
            </div>

            @if($post->approved_at)
                <div>
                    <p class="text-gray-600">Approved</p>
                    <p class="font-medium text-gray-900">{{ $post->approved_at->format('M d, Y H:i') }}</p>
                </div>

                <div>
                    <p class="text-gray-600">Approved By</p>
                    <p class="font-medium text-gray-900">{{ $post->approvedBy?->name ?? 'N/A' }}</p>
                </div>
            @endif

            @if($post->rejected_at)
                <div>
                    <p class="text-gray-600">Rejected</p>
                    <p class="font-medium text-gray-900">{{ $post->rejected_at->format('M d, Y H:i') }}</p>
                </div>

                <div>
                    <p class="text-gray-600">Rejected By</p>
                    <p class="font-medium text-gray-900">{{ $post->approvedBy?->name ?? 'N/A' }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Creator Information -->
    <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <h3 class="font-semibold text-gray-900 mb-3">Creator Information</h3>
        <div class="flex items-start gap-4">
            @if($post->user->profile_picture)
                <img src="{{ asset('storage/' . $post->user->profile_picture) }}" 
                     alt="{{ $post->user->name }}" 
                     class="w-16 h-16 rounded-full object-cover">
            @else
                <div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center text-white text-2xl font-bold">
                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <p class="font-semibold text-gray-900">{{ $post->user->name }}</p>
                <p class="text-sm text-gray-600">{{ $post->user->email }}</p>
                <p class="text-sm text-gray-600 mt-1">
                    <i class="fas fa-graduation-cap mr-1"></i>
                    @if($post->user->graduation_year)
                        Graduated {{ $post->user->graduation_year }}
                    @else
                        Graduation year not specified
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Rejection Reason (if rejected) -->
    @if($post->status === 'rejected' && $post->rejected_reason)
        <div class="mb-6 p-4 bg-red-50 rounded-lg border border-red-200">
            <h3 class="font-semibold text-red-900 mb-2">Rejection Reason</h3>
            <p class="text-red-800">{{ $post->rejected_reason }}</p>
        </div>
    @endif

    <!-- Close Button -->
    <div class="flex justify-end">
        <button onclick="closePostDetailModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-900 px-6 py-2 rounded-lg font-medium">
            Close
        </button>
    </div>
</div>
