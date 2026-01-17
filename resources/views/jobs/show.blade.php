@extends('layouts.app')

@section('title', $job->title . ' - Job Details')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Status Banner for Pending/Rejected Jobs -->
    @if($job->status === 'pending')
    <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-clock text-yellow-500 text-xl mr-3"></i>
            <div>
                <h4 class="text-sm font-medium text-yellow-800">Pending Approval</h4>
                <p class="text-sm text-yellow-600">This job posting is awaiting approval from a Super Admin before it will be visible to other users.</p>
            </div>
        </div>
        @if(Auth::user()->isSuperAdmin())
        <div class="flex gap-3 mt-4">
            <form action="{{ route('admin.jobs.approve', $job) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                    <i class="fas fa-check mr-2"></i>Approve Job
                </button>
            </form>
            <button onclick="showRejectModal()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                <i class="fas fa-times mr-2"></i>Reject Job
            </button>
        </div>
        @endif
    </div>
    @elseif($job->status === 'rejected')
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
        <div class="flex items-center">
            <i class="fas fa-times-circle text-red-500 text-xl mr-3"></i>
            <div>
                <h4 class="text-sm font-medium text-red-800">Job Rejected</h4>
                <p class="text-sm text-red-600">This job posting was not approved.</p>
                @if($job->rejected_reason)
                <p class="text-sm text-red-700 mt-1"><strong>Reason:</strong> {{ $job->rejected_reason }}</p>
                @endif
                @if($job->rejected_at)
                <p class="text-xs text-red-500 mt-1">Rejected on {{ $job->rejected_at->format('M d, Y \a\t h:i A') }}</p>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center space-x-4">
            <a href="{{ route('jobs.index') }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $job->title }}</h1>
                <p class="text-gray-600">{{ $job->company }} • {{ $job->location }}</p>
            </div>
        </div>
        
        <div class="flex flex-wrap items-center gap-3">
            @can('update', $job)
            <a href="{{ route('jobs.edit', $job) }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Job
            </a>
            @endcan
            
            @if(Auth::user()->isSuperAdmin())
            <a href="{{ route('jobs.applicants', $job) }}" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                <i class="fas fa-users mr-2"></i>View Applicants ({{ $job->applications->count() }})
            </a>
            @endif

            @can('delete', $job)
            <form action="{{ route('jobs.destroy', $job) }}" method="POST" class="inline-block" 
                  onsubmit="return confirm('Are you sure you want to delete this job? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                    <i class="fas fa-trash mr-2"></i>Delete Job
                </button>
            </form>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Job Details Card -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <!-- Job Meta -->
                <div class="flex flex-wrap gap-3 mb-6">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $job->job_type_color }}">
                        {{ ucfirst(str_replace('-', ' ', $job->job_type)) }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $job->experience_level_color }}">
                        {{ ucfirst($job->experience_level) }} Level
                    </span>
                    @if($job->is_featured)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        <i class="fas fa-star mr-1"></i>Featured
                    </span>
                    @endif
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Job Description</h3>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                </div>

                <!-- Requirements -->
                @if($job->requirements)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Requirements</h3>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($job->requirements)) !!}
                    </div>
                </div>
                @endif

                <!-- Benefits -->
                @if($job->benefits)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Benefits & Perks</h3>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($job->benefits)) !!}
                    </div>
                </div>
                @endif

                <!-- Skills -->
                @if($job->skills_required && count($job->skills_required) > 0)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Required Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($job->skills_required as $skill)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Application Card -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Apply for this Job</h3>
                
                <!-- Salary -->
                @if($job->salary_min || $job->salary_max)
                <div class="mb-4">
                    <div class="text-sm text-gray-500">Salary</div>
                    <div class="text-lg font-semibold text-gray-900">{{ $job->formatted_salary }}</div>
                </div>
                @endif

                <!-- Application Deadline -->
                @if($job->application_deadline)
                <div class="mb-4">
                    <div class="text-sm text-gray-500">Application Deadline</div>
                    <div class="text-sm font-medium text-gray-900">{{ $job->application_deadline->format('M d, Y') }}</div>
                    @if($job->days_left !== null)
                        @if($job->days_left > 0)
                        <div class="text-xs text-green-600">{{ $job->days_left }} days left</div>
                        @else
                        <div class="text-xs text-red-600">Deadline passed</div>
                        @endif
                    @endif
                </div>
                @endif

                <!-- Application Buttons -->
                <div class="space-y-3">
                    @if(Auth::user()->isAlumnus())
                        @php
                            $hasApplied = $job->applications()->where('user_id', Auth::id())->exists();
                        @endphp
                        
                        @if(!$hasApplied && $job->is_active && !$job->is_expired)
                        <button id="apply-btn" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            <i class="fas fa-paper-plane mr-2"></i>Apply for this Job
                        </button>
                        @elseif($hasApplied)
                        <div class="w-full bg-green-100 text-green-800 px-4 py-2 rounded-md text-sm font-medium text-center">
                            <i class="fas fa-check mr-2"></i>Application Submitted
                        </div>
                        @else
                        <div class="w-full bg-gray-100 text-gray-600 px-4 py-2 rounded-md text-sm font-medium text-center">
                            <i class="fas fa-times mr-2"></i>Applications Closed
                        </div>
                        @endif
                    @elseif(Auth::user()->isSuperAdmin())
                        <!-- Super Admin View - No Apply Button -->
                        <div class="w-full bg-blue-50 text-blue-800 px-4 py-2 rounded-md text-sm font-medium text-center">
                            <i class="fas fa-user-shield mr-2"></i>Super Admin View
                        </div>
                    @else
                        <!-- Other roles (department admin, etc.) -->
                        <div class="w-full bg-gray-100 text-gray-600 px-4 py-2 rounded-md text-sm font-medium text-center">
                            <i class="fas fa-info-circle mr-2"></i>Only Alumni can apply
                        </div>
                    @endif

                    @if($job->application_url)
                    <a href="{{ $job->application_url }}" target="_blank" 
                       class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-md text-sm font-medium text-center block">
                        <i class="fas fa-external-link-alt mr-2"></i>Apply Online
                    </a>
                    @endif

                    @if($job->application_email)
                    <a href="mailto:{{ $job->application_email }}?subject=Application for {{ $job->title }}" 
                       class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-md text-sm font-medium text-center block">
                        <i class="fas fa-envelope mr-2"></i>Email Application
                    </a>
                    @endif
                </div>
            </div>

            <!-- Job Info Card -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Job Information</h3>
                
                <div class="space-y-3">
                    <div>
                        <div class="text-sm text-gray-500">Posted</div>
                        <div class="text-sm font-medium text-gray-900">{{ $job->time_ago }}</div>
                    </div>
                    
                    <div>
                        <div class="text-sm text-gray-500">Job Type</div>
                        <div class="text-sm font-medium text-gray-900">{{ ucfirst(str_replace('-', ' ', $job->job_type)) }}</div>
                    </div>
                    
                    <div>
                        <div class="text-sm text-gray-500">Experience Level</div>
                        <div class="text-sm font-medium text-gray-900">{{ ucfirst($job->experience_level) }}</div>
                    </div>
                    
                    @if($job->department)
                    <div>
                        <div class="text-sm text-gray-500">Preferred Department</div>
                        <div class="text-sm font-medium text-gray-900">{{ $job->department->name }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Contact Info Card -->
            @if($job->contact_person || $job->contact_email || $job->contact_phone)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h3>
                
                <div class="space-y-3">
                    @if($job->contact_person)
                    <div>
                        <div class="text-sm text-gray-500">Contact Person</div>
                        <div class="text-sm font-medium text-gray-900">{{ $job->contact_person }}</div>
                    </div>
                    @endif
                    
                    @if($job->contact_email)
                    <div>
                        <div class="text-sm text-gray-500">Email</div>
                        <div class="text-sm font-medium text-gray-900">
                            <a href="mailto:{{ $job->contact_email }}" class="text-blue-600 hover:text-blue-800">
                                {{ $job->contact_email }}
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if($job->contact_phone)
                    <div>
                        <div class="text-sm text-gray-500">Phone</div>
                        <div class="text-sm font-medium text-gray-900">
                            <a href="tel:{{ $job->contact_phone }}" class="text-blue-600 hover:text-blue-800">
                                {{ $job->contact_phone }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Related Jobs -->
    @if($relatedJobs && $relatedJobs->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Jobs</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedJobs as $relatedJob)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                    <a href="{{ route('jobs.show', $relatedJob) }}" class="hover:text-blue-600">
                        {{ $relatedJob->title }}
                    </a>
                </h3>
                <p class="text-gray-600 mb-3">{{ $relatedJob->company }} • {{ $relatedJob->location }}</p>
                <div class="flex items-center justify-between">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $relatedJob->job_type_color }}">
                        {{ ucfirst(str_replace('-', ' ', $relatedJob->job_type)) }}
                    </span>
                    <span class="text-sm text-gray-500">{{ $relatedJob->time_ago }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Job Application Modal -->
<div id="application-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Apply for {{ $job->title }}</h3>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="application-form" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="cover_letter" class="block text-sm font-medium text-gray-700 mb-2">Cover Letter *</label>
                        <textarea id="cover_letter" name="cover_letter" rows="6" required
                                  placeholder="Tell us why you're interested in this position and what makes you a great fit..."
                                  class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                        <div class="text-xs text-gray-500 mt-1">Maximum 5000 characters</div>
                    </div>

                    <div>
                        <label for="resume" class="block text-sm font-medium text-gray-700 mb-2">Resume (Optional)</label>
                        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <div class="text-xs text-gray-500 mt-1">Accepted formats: PDF, DOC, DOCX (Max 5MB)</div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Additional Information (Optional)</label>
                        <div class="space-y-2">
                            <div>
                                <label for="portfolio_url" class="block text-xs text-gray-600">Portfolio URL</label>
                                <input type="url" id="portfolio_url" name="additional_info[portfolio_url]" 
                                       placeholder="https://your-portfolio.com"
                                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="linkedin_url" class="block text-xs text-gray-600">LinkedIn Profile</label>
                                <input type="url" id="linkedin_url" name="additional_info[linkedin_url]" 
                                       placeholder="https://linkedin.com/in/yourprofile"
                                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="expected_salary" class="block text-xs text-gray-600">Expected Salary</label>
                                <input type="text" id="expected_salary" name="additional_info[expected_salary]" 
                                       placeholder="e.g., 8-12 LPA"
                                       class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200">
                    <button type="button" id="cancel-application" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-sm font-medium">
                        Cancel
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        <span class="text-gray-700">Submitting application...</span>
    </div>
</div>

<!-- Reject Job Modal (Super Admin Only) -->
@if(Auth::user()->isSuperAdmin() && $job->status === 'pending')
<div id="reject-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Reject Job Posting</h3>
                <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <p class="text-gray-600 mb-4">Please provide a reason for rejecting "{{ $job->title }}"</p>
            <form action="{{ route('admin.jobs.reject', $job) }}" method="POST">
                @csrf
                <textarea name="reason" rows="4" required minlength="10"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    placeholder="Enter rejection reason (minimum 10 characters)..."></textarea>
                <div class="flex gap-3 mt-4">
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition">
                        <i class="fas fa-times mr-2"></i> Reject Job
                    </button>
                    <button type="button" onclick="closeRejectModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showRejectModal() {
    document.getElementById('reject-modal').classList.remove('hidden');
    document.getElementById('reject-modal').classList.add('flex');
}

function closeRejectModal() {
    document.getElementById('reject-modal').classList.add('hidden');
    document.getElementById('reject-modal').classList.remove('flex');
}

document.getElementById('reject-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const applyBtn = document.getElementById('apply-btn');
    const modal = document.getElementById('application-modal');
    const closeModal = document.getElementById('close-modal');
    const cancelBtn = document.getElementById('cancel-application');
    const form = document.getElementById('application-form');
    const loadingOverlay = document.getElementById('loading-overlay');

    // Show modal
    if (applyBtn) {
        applyBtn.addEventListener('click', function() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    }

    // Hide modal
    function hideModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    if (closeModal) closeModal.addEventListener('click', hideModal);
    if (cancelBtn) cancelBtn.addEventListener('click', hideModal);

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            hideModal();
        }
    });

    // Handle form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            loadingOverlay.classList.remove('hidden');
            loadingOverlay.classList.add('flex');

            const formData = new FormData(form);

            fetch('{{ route('jobs.apply', $job) }}', {
                method: 'POST',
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
                    hideModal();
                    // Reload page to show updated application status
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    if (data.errors) {
                        Object.keys(data.errors).forEach(key => {
                            data.errors[key].forEach(error => {
                                toastr.error(error);
                            });
                        });
                    } else {
                        toastr.error(data.message || 'Failed to submit application');
                    }
                }
            })
            .catch(error => {
                loadingOverlay.classList.add('hidden');
                loadingOverlay.classList.remove('flex');
                console.error('Error:', error);
                toastr.error('An error occurred while submitting your application');
            });
        });
    }
});
</script>
@endpush
