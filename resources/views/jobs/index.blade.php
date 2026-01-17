@extends('layouts.app')

@section('title', 'Job Board - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Job Opportunities</h1>
            <p class="mt-2 text-gray-600">Discover career opportunities shared by the alumni network</p>
            <p class="text-sm text-gray-500 mt-1">Showing {{ $jobs->total() }} job opportunities</p>
        </div>
        @can('create', App\Models\Job::class)
        <a href="{{ route('jobs.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            <i class="fas fa-plus mr-2"></i>Post Job
        </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Filters Sidebar -->
        <div class="lg:col-span-1">
            <form method="GET" action="{{ route('jobs.index') }}" class="bg-white rounded-lg shadow p-6 sticky top-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Filters</h3>
                
                <!-- Search -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Jobs</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Job title, company, skills..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Job Type -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Job Type</label>
                    <select name="job_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Types</option>
                        <option value="full-time" {{ request('job_type') == 'full-time' ? 'selected' : '' }}>Full-time</option>
                        <option value="part-time" {{ request('job_type') == 'part-time' ? 'selected' : '' }}>Part-time</option>
                        <option value="contract" {{ request('job_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                        <option value="internship" {{ request('job_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                        <option value="remote" {{ request('job_type') == 'remote' ? 'selected' : '' }}>Remote</option>
                    </select>
                </div>

                <!-- Experience Level -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Experience Level</label>
                    <select name="experience_level" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Levels</option>
                        <option value="entry" {{ request('experience_level') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                        <option value="mid" {{ request('experience_level') == 'mid' ? 'selected' : '' }}>Mid Level</option>
                        <option value="senior" {{ request('experience_level') == 'senior' ? 'selected' : '' }}>Senior Level</option>
                        <option value="lead" {{ request('experience_level') == 'lead' ? 'selected' : '' }}>Lead/Manager</option>
                    </select>
                </div>

                <!-- Location -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                    <input type="text" name="location" value="{{ request('location') }}" placeholder="City, State, Country" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Department -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                    <select name="department" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex space-x-3">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md font-medium hover:bg-blue-700">
                        Apply Filters
                    </button>
                    <a href="{{ route('jobs.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Job Listings -->
        <div class="lg:col-span-3">
            <!-- Results Header -->
            <div class="flex justify-between items-center mb-6">
                <p class="text-gray-600">Showing <span class="font-medium">{{ $jobs->count() }}</span> of <span class="font-medium">{{ $jobs->total() }}</span> job opportunities</p>
                <form method="GET" action="{{ route('jobs.index') }}" class="inline">
                    @foreach(request()->except(['sort', 'order']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="created_at" {{ request('sort', 'created_at') == 'created_at' ? 'selected' : '' }}>Most Recent</option>
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured First</option>
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Job Title A-Z</option>
                        <option value="company" {{ request('sort') == 'company' ? 'selected' : '' }}>Company A-Z</option>
                    </select>
                </form>
            </div>

            <!-- Job Cards -->
            <div class="space-y-6">
                @forelse($jobs as $job)
                    @if($job->is_featured)
                        <!-- Featured Job -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20">
                            <i class="fas fa-star mr-1"></i> Featured
                        </span>
                        <span class="text-sm opacity-90">{{ $job->time_ago }}</span>
                    </div>
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold mb-2">
                                <a href="{{ route('jobs.show', $job) }}" class="hover:underline">{{ $job->title }}</a>
                            </h3>
                            <p class="text-blue-100 mb-4">{{ $job->company }} • {{ $job->location }} • {{ ucfirst(str_replace('-', ' ', $job->job_type)) }}</p>
                            <p class="text-blue-100 mb-4">{{ Str::limit($job->description, 150) }}</p>
                            
                            @if($job->skills_required && count($job->skills_required) > 0)
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach(array_slice($job->skills_required, 0, 4) as $skill)
                                <span class="px-2 py-1 bg-white bg-opacity-20 rounded text-xs">{{ $skill }}</span>
                                @endforeach
                            </div>
                            @endif
                            
                            <div class="flex items-center space-x-4">
                                @if($job->salary_min || $job->salary_max)
                                <span class="text-sm">{{ $job->formatted_salary }}</span>
                                @endif
                                <span class="text-sm">{{ ucfirst($job->experience_level) }} level</span>
                            </div>
                        </div>
                        <div class="ml-6">
                            <a href="{{ route('jobs.show', $job) }}" class="bg-white text-blue-600 px-6 py-2 rounded-md font-medium hover:bg-gray-100">
                                View Details
                            </a>
                        </div>
                    </div>
                    @if($job->poster)
                    <div class="mt-4 pt-4 border-t border-white border-opacity-20">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-sm font-bold mr-3">
                                {{ strtoupper(substr($job->poster->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium">Posted by {{ $job->poster->name }}</p>
                                @if($job->poster->graduation_year)
                                <p class="text-xs opacity-90">Class of {{ $job->poster->graduation_year }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                    @else
                        <!-- Regular Job Card -->
                        <div class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow p-6 {{ $job->status !== 'approved' ? 'border-l-4 ' . ($job->status === 'pending' ? 'border-yellow-400' : 'border-red-400') : '' }}">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-2">
                                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                            <i class="fas fa-building text-blue-600 text-xl"></i>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    <a href="{{ route('jobs.show', $job) }}" class="hover:text-blue-600">{{ $job->title }}</a>
                                                </h3>
                                                @if($job->status === 'pending')
                                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-clock mr-1"></i>Pending Approval
                                                </span>
                                                @elseif($job->status === 'rejected')
                                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                                    <i class="fas fa-times mr-1"></i>Rejected
                                                </span>
                                                @endif
                                            </div>
                                            <p class="text-gray-600">{{ $job->company }} • {{ $job->location }} • {{ ucfirst(str_replace('-', ' ', $job->job_type)) }}</p>
                                        </div>
                                    </div>
                                    @if($job->status === 'rejected' && $job->rejected_reason && $job->posted_by === auth()->id())
                                    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
                                        <strong>Rejection Reason:</strong> {{ $job->rejected_reason }}
                                    </div>
                                    @endif
                                    <p class="text-gray-600 mb-4">{{ Str::limit($job->description, 120) }}</p>
                                    
                                    @if($job->skills_required && count($job->skills_required) > 0)
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach(array_slice($job->skills_required, 0, 4) as $skill)
                                        <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                    @endif
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                                            @if($job->salary_min || $job->salary_max)
                                            <span>{{ $job->formatted_salary }}</span>
                                            @endif
                                            <span>{{ ucfirst($job->experience_level) }} level</span>
                                            <span>{{ $job->time_ago }}</span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            @can('update', $job)
                                            <a href="{{ route('jobs.edit', $job) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            @endcan
                                            <a href="{{ route('jobs.show', $job) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($job->poster)
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="flex items-center">
                                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold mr-2">
                                        {{ strtoupper(substr($job->poster->name, 0, 2)) }}
                                    </div>
                                    <p class="text-sm text-gray-600">
                                        Posted by {{ $job->poster->name }}
                                        @if($job->poster->graduation_year)
                                        (Class of {{ $job->poster->graduation_year }})
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @endif
                        </div>
                    @endif
                @empty
                    <!-- No Jobs Found -->
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-briefcase text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-medium text-gray-900 mb-2">No jobs found</h3>
                        <p class="text-gray-500 mb-6">Try adjusting your filters or check back later for new opportunities.</p>
                        @can('create', App\Models\Job::class)
                        <a href="{{ route('jobs.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md text-sm font-medium">
                            <i class="fas fa-plus mr-2"></i>Post First Job
                        </a>
                        @endcan
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($jobs->hasPages())
            <div class="mt-8">
                {{ $jobs->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
