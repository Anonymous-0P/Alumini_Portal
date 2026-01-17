@extends('layouts.app')

@section('title', 'User Management - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">User Management</h1>
            <p class="mt-2 text-gray-600">Manage alumni registrations, approvals, and user roles</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.users.export') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium inline-flex items-center">
                <i class="fas fa-download mr-2"></i>Export Users
            </a>
            <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium inline-flex items-center">
                <i class="fas fa-user-plus mr-2"></i>Add User
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div id="stats-cards" class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-semibold text-gray-900" id="total-users">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-user-clock text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Approval</p>
                    <p class="text-2xl font-semibold text-gray-900" id="pending-users">{{ $stats['pending'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-user-check text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Users</p>
                    <p class="text-2xl font-semibold text-gray-900" id="active-users">{{ $stats['active'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-user-times text-red-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Inactive Users</p>
                    <p class="text-2xl font-semibold text-gray-900" id="inactive-users">{{ $stats['inactive'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-lg shadow mb-6" x-data="{ filtersOpen: false }">
        <div class="p-6">
            <div class="flex flex-col lg:flex-row gap-4 mb-4">
                <div class="flex-1">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="search-input" placeholder="Search by name, email, USN..." 
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                               value="{{ request('search') }}">
                    </div>
                </div>
                <button @click="filtersOpen = !filtersOpen" 
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-filter mr-2"></i>
                    Filters
                    <i class="fas fa-chevron-down ml-2" :class="{ 'rotate-180': filtersOpen }"></i>
                </button>
            </div>

            <div x-show="filtersOpen" x-transition class="border-t border-gray-200 pt-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status-filter" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select id="role-filter" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Roles</option>
                            <option value="alumnus" {{ request('role') === 'alumnus' ? 'selected' : '' }}>Alumni</option>
                            <option value="chapter_admin" {{ request('role') === 'chapter_admin' ? 'selected' : '' }}>Chapter Admin</option>
                            <option value="department_admin" {{ request('role') === 'department_admin' ? 'selected' : '' }}>Department Admin</option>
                            <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                        <select id="department-filter" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Graduation Year</label>
                        <select id="graduation-year-filter" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Years</option>
                            @for($year = date('Y'); $year >= 2000; $year--)
                                <option value="{{ $year }}" {{ request('graduation_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Table -->
    <div id="user-table-container" class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Users</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">
                        Showing {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} of {{ $users->total() }}
                    </span>
                    <select id="per-page-select" class="border border-gray-300 rounded px-2 py-1 text-sm">
                        <option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20 per page</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                </div>
            </div>
        </div>

        @include('admin.users.partials.user-table', ['users' => $users])
        @include('admin.users.partials.pagination', ['users' => $users])
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;
let searchTimeout;

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
});

function initializeEventListeners() {
    // Search input with debounce
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                currentPage = 1;
                loadUsers();
            }, 500);
        });
    }

    // Filter dropdowns
    ['status-filter', 'role-filter', 'department-filter', 'graduation-year-filter', 'per-page-select'].forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', function() {
                currentPage = 1;
                loadUsers();
            });
        }
    });

    // Select all checkbox
    document.addEventListener('change', function(e) {
        if (e.target.id === 'select-all') {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
            updateBulkActionButtons();
        } else if (e.target.classList.contains('user-checkbox')) {
            updateBulkActionButtons();
            updateSelectAllCheckbox();
        }
    });
}

function loadUsers(page = 1) {
    currentPage = page;
    
    const params = new URLSearchParams({
        search: document.getElementById('search-input')?.value || '',
        status: document.getElementById('status-filter')?.value || '',
        role: document.getElementById('role-filter')?.value || '',
        department: document.getElementById('department-filter')?.value || '',
        graduation_year: document.getElementById('graduation-year-filter')?.value || '',
        per_page: document.getElementById('per-page-select')?.value || '20',
        page: page
    });

    // Show loading state
    showLoading();

    fetch(`{{ route('admin.users.index') }}?${params}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Update table content
        const tableContainer = document.querySelector('#user-table-container .overflow-x-auto');
        if (tableContainer && data.html) {
            tableContainer.innerHTML = data.html;
        }

        // Update pagination
        const paginationContainer = document.querySelector('#user-table-container .bg-white.px-4.py-3');
        if (paginationContainer && data.pagination) {
            paginationContainer.innerHTML = data.pagination;
        }

        // Update stats
        if (data.stats) {
            updateStats(data.stats);
        }

        // Re-initialize event listeners for new content
        initializeEventListeners();
        hideLoading();
    })
    .catch(error => {
        console.error('Error loading users:', error);
        toastr.error('Error loading users. Please try again.');
        hideLoading();
    });
}

function loadPage(page) {
    loadUsers(page);
}

function updateStats(stats) {
    document.getElementById('total-users').textContent = stats.total;
    document.getElementById('pending-users').textContent = stats.pending;
    document.getElementById('active-users').textContent = stats.active;
    document.getElementById('inactive-users').textContent = stats.inactive;
}

function updateBulkActionButtons() {
    const selectedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
    const bulkActions = document.getElementById('bulk-actions');
    
    if (bulkActions) {
        bulkActions.style.display = selectedCheckboxes.length > 0 ? 'block' : 'none';
    }
}

function updateSelectAllCheckbox() {
    const allCheckboxes = document.querySelectorAll('.user-checkbox');
    const checkedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
    const selectAllCheckbox = document.getElementById('select-all');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.checked = allCheckboxes.length > 0 && allCheckboxes.length === checkedCheckboxes.length;
        selectAllCheckbox.indeterminate = checkedCheckboxes.length > 0 && checkedCheckboxes.length < allCheckboxes.length;
    }
}

// User action functions
function approveUser(userId) {
    if (confirm('Are you sure you want to approve this user?')) {
        performUserAction(userId, 'approve');
    }
}

function rejectUser(userId) {
    if (confirm('Are you sure you want to reject this user?')) {
        performUserAction(userId, 'reject');
    }
}

function suspendUser(userId) {
    if (confirm('Are you sure you want to suspend this user?')) {
        performUserAction(userId, 'toggle-suspension');
    }
}

function unsuspendUser(userId) {
    if (confirm('Are you sure you want to unsuspend this user?')) {
        performUserAction(userId, 'toggle-suspension');
    }
}

function performUserAction(userId, action) {
    const url = `{{ route('admin.users.index') }}/${userId}/${action}`;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success(data.message);
            loadUsers(currentPage); // Reload current page
        } else {
            toastr.error(data.message);
        }
    })
    .catch(error => {
        console.error('Error performing action:', error);
        toastr.error('An error occurred. Please try again.');
    });
}

// Utility functions
function showLoading() {
    const tableContainer = document.querySelector('#user-table-container .overflow-x-auto');
    if (tableContainer) {
        tableContainer.style.opacity = '0.5';
        tableContainer.style.pointerEvents = 'none';
    }
}

function hideLoading() {
    const tableContainer = document.querySelector('#user-table-container .overflow-x-auto');
    if (tableContainer) {
        tableContainer.style.opacity = '1';
        tableContainer.style.pointerEvents = 'auto';
    }
}

</script>
@endpush
