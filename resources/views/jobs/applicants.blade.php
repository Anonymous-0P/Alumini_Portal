@extends('layouts.app')

@section('title', 'Job Applicants - ' . $job->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center space-x-3 mb-4">
            <a href="{{ route('jobs.show', $job) }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Job Applicants</h1>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <h2 class="text-xl font-semibold text-gray-900 mb-2">{{ $job->title }}</h2>
            <p class="text-gray-600">{{ $job->company }} • {{ $job->location }}</p>
            <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                <span><i class="fas fa-users mr-1"></i>{{ $applications->total() }} Applications</span>
                <span><i class="fas fa-calendar mr-1"></i>Posted {{ $job->time_ago }}</span>
                @if($job->application_deadline)
                <span><i class="fas fa-clock mr-1"></i>Deadline: {{ $job->application_deadline->format('M d, Y') }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        @php
            $statusCounts = $applications->groupBy('status')->map->count();
        @endphp
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Pending</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $statusCounts->get('pending', 0) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-eye text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Reviewed</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $statusCounts->get('reviewed', 0) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-star text-green-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Shortlisted</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $statusCounts->get('shortlisted', 0) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times text-red-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Rejected</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $statusCounts->get('rejected', 0) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Hired</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $statusCounts->get('hired', 0) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Filter Applications</h3>
        </div>
        <div class="p-4">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-64">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           placeholder="Search by name, email, or cover letter..."
                           class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="reviewed" {{ request('status') == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                        <option value="shortlisted" {{ request('status') == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="hired" {{ request('status') == 'hired' ? 'selected' : '' }}>Hired</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Applications List -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Applications ({{ $applications->total() }})</h3>
        </div>

        @forelse($applications as $application)
        <div class="border-b border-gray-200 last:border-b-0">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <!-- Applicant Info -->
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-sm font-bold text-blue-600">
                                    {{ strtoupper(substr($application->user->name, 0, 2)) }}
                                </span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">{{ $application->user->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $application->user->email }}</p>
                                @if($application->user->graduation_year)
                                <p class="text-xs text-gray-500">Class of {{ $application->user->graduation_year }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Application Details -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <span class="text-sm font-medium text-gray-500">Applied:</span>
                                <span class="text-sm text-gray-900">{{ $application->time_ago }}</span>
                            </div>
                            @if($application->user->current_company)
                            <div>
                                <span class="text-sm font-medium text-gray-500">Current Company:</span>
                                <span class="text-sm text-gray-900">{{ $application->user->current_company }}</span>
                            </div>
                            @endif
                            @if($application->user->current_position)
                            <div>
                                <span class="text-sm font-medium text-gray-500">Current Position:</span>
                                <span class="text-sm text-gray-900">{{ $application->user->current_position }}</span>
                            </div>
                            @endif
                        </div>

                        <!-- Cover Letter -->
                        <div class="mb-4">
                            <h5 class="text-sm font-medium text-gray-700 mb-2">Cover Letter:</h5>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-sm text-gray-700">{{ Str::limit($application->cover_letter, 300) }}</p>
                                @if(strlen($application->cover_letter) > 300)
                                <button class="text-blue-600 hover:text-blue-800 text-xs mt-2" onclick="toggleFullCoverLetter({{ $application->id }})">
                                    Read more...
                                </button>
                                <div id="full-cover-letter-{{ $application->id }}" class="hidden mt-2">
                                    <p class="text-sm text-gray-700">{{ $application->cover_letter }}</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Resume -->
                        @if($application->resume_path)
                        <div class="mb-4">
                            <a href="{{ Storage::url($application->resume_path) }}" target="_blank" 
                               class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-file-pdf mr-2"></i>View Resume
                            </a>
                        </div>
                        @endif

                        <!-- Reviewer Notes -->
                        @if($application->reviewer_notes)
                        <div class="mb-4">
                            <h5 class="text-sm font-medium text-gray-700 mb-2">Reviewer Notes:</h5>
                            <div class="bg-blue-50 rounded-lg p-3">
                                <p class="text-sm text-gray-700">{{ $application->reviewer_notes }}</p>
                                @if($application->reviewer)
                                <p class="text-xs text-gray-500 mt-2">- {{ $application->reviewer->name }}</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Status and Actions -->
                    <div class="ml-6 flex flex-col items-end space-y-3">
                        <!-- Current Status -->
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $application->status_color }}">
                            {{ ucfirst($application->status) }}
                        </span>

                        <!-- Status Update Form -->
                        <div class="bg-gray-50 rounded-lg p-3 w-64">
                            <form class="status-update-form" data-application-id="{{ $application->id }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Update Status</label>
                                    <select name="status" class="block w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                        <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                        <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="hired" {{ $application->status == 'hired' ? 'selected' : '' }}>Hired</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Notes</label>
                                    <textarea name="reviewer_notes" rows="2" placeholder="Add notes..." 
                                              class="block w-full px-2 py-1 text-sm border border-gray-300 rounded focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ $application->reviewer_notes }}</textarea>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                                    Update Status
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="p-12 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-users text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No applications yet</h3>
            <p class="text-gray-500">Applications will appear here once alumni start applying for this job.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($applications->hasPages())
    <div class="mt-6">
        {{ $applications->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        <span class="text-gray-700">Updating status...</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleFullCoverLetter(applicationId) {
    const element = document.getElementById(`full-cover-letter-${applicationId}`);
    element.classList.toggle('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.status-update-form');
    const loadingOverlay = document.getElementById('loading-overlay');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const applicationId = form.dataset.applicationId;
            const formData = new FormData(form);
            
            loadingOverlay.classList.remove('hidden');
            loadingOverlay.classList.add('flex');

            fetch(`/applications/${applicationId}/status`, {
                method: 'PATCH',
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
                    // Reload the page to show updated status
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    if (data.errors) {
                        Object.keys(data.errors).forEach(key => {
                            data.errors[key].forEach(error => {
                                toastr.error(error);
                            });
                        });
                    } else {
                        toastr.error(data.message || 'Failed to update status');
                    }
                }
            })
            .catch(error => {
                loadingOverlay.classList.add('hidden');
                loadingOverlay.classList.remove('flex');
                console.error('Error:', error);
                toastr.error('An error occurred while updating the status');
            });
        });
    });
});
</script>
@endpush
