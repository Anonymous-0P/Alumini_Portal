@extends('layouts.app')

@section('title', 'Pending Job Approvals - Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li>
                    <a href="{{ route('admin.super.index') }}" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-cog"></i>
                        <span class="ml-1">Admin</span>
                    </a>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                    <span class="text-gray-900 font-medium">Pending Jobs</span>
                </li>
            </ol>
        </nav>
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Pending Job Approvals</h1>
                <p class="mt-2 text-gray-600">Review and approve job postings submitted by alumni</p>
            </div>
            <span class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full text-sm font-medium">
                {{ $pendingJobs->total() }} Pending
            </span>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
    @endif

    @if($pendingJobs->isEmpty())
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-check text-2xl text-green-500"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">All Caught Up!</h3>
        <p class="text-gray-500">There are no job postings pending approval.</p>
        <a href="{{ route('jobs.index') }}" class="inline-flex items-center mt-4 text-blue-600 hover:text-blue-500">
            <i class="fas fa-arrow-left mr-2"></i> Back to Jobs
        </a>
    </div>
    @else
    <div class="space-y-6">
        @foreach($pendingJobs as $job)
        <div class="bg-white rounded-lg shadow-md overflow-hidden" id="job-{{ $job->id }}">
            <div class="p-6">
                <!-- Job Header -->
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i> Pending Review
                            </span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $job->job_type_color }}">
                                {{ ucfirst(str_replace('-', ' ', $job->job_type)) }}
                            </span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full {{ $job->experience_level_color }}">
                                {{ ucfirst($job->experience_level) }} Level
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $job->title }}</h3>
                        <p class="text-gray-600 mt-1">
                            <i class="fas fa-building mr-1"></i> {{ $job->company }}
                            <span class="mx-2">•</span>
                            <i class="fas fa-map-marker-alt mr-1"></i> {{ $job->location }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Submitted {{ $job->created_at->diffForHumans() }}</p>
                        @if($job->formatted_salary)
                        <p class="text-lg font-semibold text-green-600 mt-1">{{ $job->formatted_salary }}</p>
                        @endif
                    </div>
                </div>

                <!-- Poster Info -->
                <div class="flex items-center mb-4 p-3 bg-gray-50 rounded-lg">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold mr-3">
                        {{ strtoupper(substr($job->poster->first_name ?? 'A', 0, 1)) }}{{ strtoupper(substr($job->poster->last_name ?? '', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Posted by: {{ $job->poster->first_name ?? 'Unknown' }} {{ $job->poster->last_name ?? '' }}</p>
                        <p class="text-xs text-gray-500">{{ $job->poster->email ?? '' }}</p>
                    </div>
                </div>

                <!-- Job Description Preview -->
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Description</h4>
                    <p class="text-gray-600 text-sm">{{ Str::limit($job->description, 300) }}</p>
                </div>

                @if($job->requirements)
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Requirements</h4>
                    <p class="text-gray-600 text-sm">{{ Str::limit($job->requirements, 200) }}</p>
                </div>
                @endif

                @if($job->skills_required && count($job->skills_required) > 0)
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Skills Required</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach($job->skills_required as $skill)
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Application Details -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 p-3 bg-gray-50 rounded-lg text-sm">
                    @if($job->application_deadline)
                    <div>
                        <span class="text-gray-500">Deadline:</span>
                        <span class="font-medium ml-1">{{ $job->application_deadline->format('M d, Y') }}</span>
                    </div>
                    @endif
                    @if($job->contact_person)
                    <div>
                        <span class="text-gray-500">Contact:</span>
                        <span class="font-medium ml-1">{{ $job->contact_person }}</span>
                    </div>
                    @endif
                    @if($job->contact_email)
                    <div>
                        <span class="text-gray-500">Email:</span>
                        <span class="font-medium ml-1">{{ $job->contact_email }}</span>
                    </div>
                    @endif
                    @if($job->application_url)
                    <div>
                        <span class="text-gray-500">Apply URL:</span>
                        <a href="{{ $job->application_url }}" target="_blank" class="font-medium ml-1 text-blue-600 hover:underline">View Link</a>
                    </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button 
                        onclick="approveJob({{ $job->id }})"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition flex items-center justify-center"
                    >
                        <i class="fas fa-check mr-2"></i> Approve
                    </button>
                    <button 
                        onclick="showRejectModal({{ $job->id }}, '{{ addslashes($job->title) }}')"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition flex items-center justify-center"
                    >
                        <i class="fas fa-times mr-2"></i> Reject
                    </button>
                    <a 
                        href="{{ route('jobs.show', $job) }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition flex items-center justify-center"
                    >
                        <i class="fas fa-eye mr-2"></i> View Full
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($pendingJobs->hasPages())
    <div class="mt-8">
        {{ $pendingJobs->links() }}
    </div>
    @endif
    @endif
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Reject Job Posting</h3>
                <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-gray-600 mb-4">Please provide a reason for rejecting "<span id="rejectJobTitle" class="font-medium"></span>"</p>
            <form id="rejectForm">
                <input type="hidden" id="rejectJobId">
                <textarea 
                    id="rejectReason"
                    rows="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    placeholder="Enter rejection reason (minimum 10 characters)..."
                    required
                    minlength="10"
                ></textarea>
                <div class="flex gap-3 mt-4">
                    <button 
                        type="button"
                        onclick="submitReject()"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition"
                    >
                        <i class="fas fa-times mr-2"></i> Reject Job
                    </button>
                    <button 
                        type="button"
                        onclick="closeRejectModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition"
                    >
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function approveJob(jobId) {
    if (!confirm('Are you sure you want to approve this job posting?')) return;
    
    fetch(`/admin/jobs/${jobId}/approve`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById(`job-${jobId}`).remove();
            alert('Job approved successfully!');
            if (document.querySelectorAll('[id^="job-"]').length === 0) {
                location.reload();
            }
        } else {
            alert(data.message || 'Failed to approve job.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while approving the job.');
    });
}

function showRejectModal(jobId, jobTitle) {
    document.getElementById('rejectJobId').value = jobId;
    document.getElementById('rejectJobTitle').textContent = jobTitle;
    document.getElementById('rejectReason').value = '';
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}

function submitReject() {
    const jobId = document.getElementById('rejectJobId').value;
    const reason = document.getElementById('rejectReason').value;
    
    if (reason.length < 10) {
        alert('Please provide a reason with at least 10 characters.');
        return;
    }
    
    fetch(`/admin/jobs/${jobId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeRejectModal();
            document.getElementById(`job-${jobId}`).remove();
            alert('Job rejected successfully!');
            if (document.querySelectorAll('[id^="job-"]').length === 0) {
                location.reload();
            }
        } else {
            alert(data.message || 'Failed to reject job.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while rejecting the job.');
    });
}

// Close modal when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>
@endsection
