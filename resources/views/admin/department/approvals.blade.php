@extends('layouts.app')

@section('title', 'Pending Approvals - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Pending Approvals</h1>
            <p class="mt-2 text-gray-600">{{ $department->name }} Department</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.department.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Pending Approvals List -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Pending Alumni Approvals</h3>
                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $pendingUsers->total() }} pending</span>
            </div>
        </div>
        <div class="p-6">
            @if($pendingUsers->isEmpty())
                <div class="text-center py-8">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100">
                        <i class="fas fa-check text-yellow-600 text-xl"></i>
                    </div>
                    <h3 class="mt-3 text-lg font-medium text-gray-900">No pending approvals</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        There are currently no pending alumni registrations for your department.
                    </p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($pendingUsers as $user)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg bg-yellow-50">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-500">USN: {{ $user->usn }} • Class of {{ $user->graduation_year }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                @if(auth()->user()->hasRole('super-admin'))
                                    <button 
                                        class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 approve-user"
                                        data-user-id="{{ $user->id }}" 
                                        data-user-name="{{ $user->name }}"
                                        data-approve-url="{{ route('admin.department.users.approve', $user->id) }}"
                                    >
                                        <i class="fas fa-check mr-1"></i>Approve
                                    </button>
                                    <button 
                                        class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 reject-user"
                                        data-user-id="{{ $user->id }}" 
                                        data-user-name="{{ $user->name }}"
                                        data-reject-url="{{ route('admin.department.users.reject', $user->id) }}"
                                    >
                                        <i class="fas fa-times mr-1"></i>Reject
                                    </button>
                                @else
                                    <p class="text-xs text-gray-500 mt-1">Only super admins can approve/reject users</p>
                                @endif
                                <button class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                </div>

                <div class="mt-6">
                    {{ $pendingUsers->links() }}
                </div>
            @endif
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
