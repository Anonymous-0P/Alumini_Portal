@extends('layouts.app')

@section('title', 'Department Alumni - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Department Alumni</h1>
            <p class="mt-2 text-gray-600">{{ $department->name }} Department</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.department.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-download mr-2"></i>Export Alumni List
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Filter Alumni</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.department.alumni') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" id="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name, Email, USN..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">All Statuses</option>
                        <option value="approved" {{ isset($filters['status']) && $filters['status'] == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="pending" {{ isset($filters['status']) && $filters['status'] == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="rejected" {{ isset($filters['status']) && $filters['status'] == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="suspended" {{ isset($filters['status']) && $filters['status'] == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
                <div>
                    <label for="graduation_year" class="block text-sm font-medium text-gray-700 mb-1">Graduation Year</label>
                    <select name="graduation_year" id="graduation_year" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">All Years</option>
                        @foreach($graduationYears as $year)
                            <option value="{{ $year }}" {{ isset($filters['graduation_year']) && $filters['graduation_year'] == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-filter mr-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('admin.department.alumni') }}" class="ml-2 text-gray-600 hover:text-gray-900 px-4 py-2 text-sm font-medium">
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Alumni List -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Alumni List</h3>
                <span class="text-sm text-gray-600">{{ $alumni->total() }} alumni found</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">USN</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Graduation Year</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($alumni as $alumnus)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        @if($alumnus->profile_picture)
                                            <img class="h-10 w-10 rounded-full" src="{{ asset('storage/' . $alumnus->profile_picture) }}" alt="{{ $alumnus->name }}">
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                                                {{ strtoupper(substr($alumnus->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $alumnus->name }}</div>
                                        @if($alumnus->current_position && $alumnus->current_company)
                                            <div class="text-sm text-gray-500">{{ $alumnus->current_position }} at {{ $alumnus->current_company }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $alumnus->usn }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $alumnus->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $alumnus->graduation_year }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($alumnus->status === 'approved')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Approved
                                    </span>
                                @elseif($alumnus->status === 'pending')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @elseif($alumnus->status === 'rejected')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Rejected
                                    </span>
                                @elseif($alumnus->status === 'suspended')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Suspended
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="#" class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($alumnus->status === 'pending')
                                        <button 
                                            class="text-green-600 hover:text-green-900 approve-user" 
                                            data-user-id="{{ $alumnus->id }}" 
                                            data-user-name="{{ $alumnus->name }}"
                                            data-approve-url="{{ route('admin.department.users.approve', $alumnus->id) }}"
                                        >
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button 
                                            class="text-red-600 hover:text-red-900 reject-user" 
                                            data-user-id="{{ $alumnus->id }}" 
                                            data-user-name="{{ $alumnus->name }}"
                                            data-reject-url="{{ route('admin.department.users.reject', $alumnus->id) }}"
                                        >
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                No alumni found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $alumni->links() }}
        </div>
    </div>
</div>

<!-- Approve User Modal -->
<div id="approveUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Approve User</h3>
        </div>
        <div class="p-6">
            <p class="text-gray-700">Are you sure you want to approve <span id="approveUserName" class="font-semibold"></span>?</p>
            <p class="text-sm text-gray-500 mt-2">This will grant them access to the alumni portal.</p>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
            <button id="cancelApprove" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-medium">
                Cancel
            </button>
            <button id="confirmApprove" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Approve
            </button>
        </div>
    </div>
</div>

<!-- Reject User Modal -->
<div id="rejectUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Reject User</h3>
        </div>
        <div class="p-6">
            <p class="text-gray-700">Are you sure you want to reject <span id="rejectUserName" class="font-semibold"></span>?</p>
            <div class="mt-4">
                <label for="rejectReason" class="block text-sm font-medium text-gray-700 mb-1">Reason for rejection (optional)</label>
                <textarea id="rejectReason" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" placeholder="Provide a reason for rejection..."></textarea>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
            <button id="cancelReject" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-medium">
                Cancel
            </button>
            <button id="confirmReject" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                Reject
            </button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Approve user functionality
        const approveUserModal = document.getElementById('approveUserModal');
        const approveUserName = document.getElementById('approveUserName');
        const cancelApprove = document.getElementById('cancelApprove');
        const confirmApprove = document.getElementById('confirmApprove');
        let approveUrl = '';

        document.querySelectorAll('.approve-user').forEach(button => {
            button.addEventListener('click', function() {
                const userName = this.getAttribute('data-user-name');
                approveUrl = this.getAttribute('data-approve-url');
                approveUserName.textContent = userName;
                approveUserModal.classList.remove('hidden');
            });
        });

        cancelApprove.addEventListener('click', function() {
            approveUserModal.classList.add('hidden');
        });

        confirmApprove.addEventListener('click', function() {
            // Send AJAX request to approve user
            fetch(approveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message and reload page
                    alert('User approved successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while approving the user.');
            })
            .finally(() => {
                approveUserModal.classList.add('hidden');
            });
        });

        // Reject user functionality
        const rejectUserModal = document.getElementById('rejectUserModal');
        const rejectUserName = document.getElementById('rejectUserName');
        const rejectReason = document.getElementById('rejectReason');
        const cancelReject = document.getElementById('cancelReject');
        const confirmReject = document.getElementById('confirmReject');
        let rejectUrl = '';

        document.querySelectorAll('.reject-user').forEach(button => {
            button.addEventListener('click', function() {
                const userName = this.getAttribute('data-user-name');
                rejectUrl = this.getAttribute('data-reject-url');
                rejectUserName.textContent = userName;
                rejectReason.value = '';
                rejectUserModal.classList.remove('hidden');
            });
        });

        cancelReject.addEventListener('click', function() {
            rejectUserModal.classList.add('hidden');
        });

        confirmReject.addEventListener('click', function() {
            // Send AJAX request to reject user
            fetch(rejectUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    reason: rejectReason.value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message and reload page
                    alert('User rejected successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while rejecting the user.');
            })
            .finally(() => {
                rejectUserModal.classList.add('hidden');
            });
        });
    });
</script>
@endsection
