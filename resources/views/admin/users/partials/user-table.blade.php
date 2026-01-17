<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($users as $user)
                <tr class="user-row {{ $user->status === 'pending' ? 'bg-yellow-50' : '' }}" data-user-id="{{ $user->id }}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <input type="checkbox" name="selected_users[]" value="{{ $user->id }}" class="user-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 {{ $user->profile_picture ? '' : 'bg-' . ['blue', 'purple', 'green', 'red', 'yellow', 'indigo'][array_rand(['blue', 'purple', 'green', 'red', 'yellow', 'indigo'])] . '-600' }} rounded-full flex items-center justify-center text-white text-sm font-bold">
                                @if($user->profile_picture)
                                    <img src="{{ $user->profile_picture }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full">
                                @else
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                @endif
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                @if($user->usn)
                                    <div class="text-xs text-gray-400">USN: {{ $user->usn }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $user->department->name ?? 'N/A' }}</div>
                        @if($user->graduation_year)
                            <div class="text-sm text-gray-500">Class of {{ $user->graduation_year }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            @if($user->role === 'super_admin') bg-red-100 text-red-800
                            @elseif($user->role === 'department_admin') bg-purple-100 text-purple-800
                            @elseif($user->role === 'chapter_admin') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            @if($user->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($user->status === 'approved') bg-green-100 text-green-800
                            @elseif($user->status === 'rejected') bg-red-100 text-red-800
                            @elseif($user->status === 'suspended') bg-gray-100 text-gray-800
                            @endif">
                            @if($user->status === 'pending')
                                <i class="fas fa-clock mr-1"></i> Pending
                            @elseif($user->status === 'approved')
                                <i class="fas fa-check-circle mr-1"></i> Active
                            @elseif($user->status === 'rejected')
                                <i class="fas fa-times-circle mr-1"></i> Rejected
                            @elseif($user->status === 'suspended')
                                <i class="fas fa-ban mr-1"></i> Suspended
                            @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $user->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            @if($user->status === 'pending')
                                <button onclick="approveUser({{ $user->id }})" 
                                        class="bg-green-600 text-white px-2 py-1 rounded text-xs hover:bg-green-700 transition-colors"
                                        title="Approve User">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button onclick="rejectUser({{ $user->id }})" 
                                        class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700 transition-colors"
                                        title="Reject User">
                                    <i class="fas fa-times"></i>
                                </button>
                            @else
                                <a href="{{ route('admin.users.edit', $user) }}" 
                                   class="text-blue-600 hover:text-blue-900 transition-colors"
                                   title="Edit User">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->status !== 'suspended')
                                    <button onclick="suspendUser({{ $user->id }})" 
                                            class="text-red-600 hover:text-red-900 transition-colors"
                                            title="Suspend User">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                @else
                                    <button onclick="unsuspendUser({{ $user->id }})" 
                                            class="text-green-600 hover:text-green-900 transition-colors"
                                            title="Unsuspend User">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                @endif
                            @endif
                            <a href="{{ route('admin.users.show', $user) }}" 
                               class="text-blue-600 hover:text-blue-900 transition-colors"
                               title="View User">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center">
                        <div class="text-gray-500">
                            <i class="fas fa-users text-4xl mb-4"></i>
                            <p class="text-lg font-medium">No users found</p>
                            <p class="text-sm">Try adjusting your search or filter criteria</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
