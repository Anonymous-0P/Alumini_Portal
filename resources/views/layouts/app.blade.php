<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Alumni Portal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.10.3/dist/cdn.min.js" defer></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('notificationSystem', () => ({
                notificationOpen: false,
                unreadCount: 0,
                notifications: [],
                browserNotificationsEnabled: false,
                
                initNotifications() {
                    console.log('Initializing notification system...');
                    
                    // Initialize connection request tracking
                    this.lastConnectionRequestKey = '';
                    
                    // Check if browser notifications are supported and enabled
                    if ('Notification' in window) {
                        console.log('Browser notifications are supported');
                        console.log('Current permission status:', Notification.permission);
                        
                        this.browserNotificationsEnabled = Notification.permission === 'granted';
                        
                        // Request permission for all users
                        if (Notification.permission === 'default') {
                            console.log('Requesting notification permission...');
                            // Request permission immediately for super admins
                            Notification.requestPermission().then(permission => {
                                console.log('Permission response:', permission);
                                this.browserNotificationsEnabled = permission === 'granted';
                                
                                if (permission === 'granted') {
                                    console.log('Permission granted, sending welcome notification');
                                    // Send a welcome notification
                                    setTimeout(() => {
                                        try {
                                            const notification = new Notification('Alumni Portal Notifications', {
                                                body: 'Browser notifications are now enabled! You\'ll receive alerts for new registrations.',
                                                icon: '/favicon.ico',
                                                tag: 'welcome',
                                                requireInteraction: false // Allow auto-close
                                            });
                                            
                                            // Auto-close after 10 seconds
                                            setTimeout(() => notification.close(), 10000);
                                            
                                            notification.onclick = function() {
                                                window.focus();
                                                this.close();
                                            };
                                            
                                            console.log('Welcome notification sent');
                                        } catch (error) {
                                            console.error('Error sending welcome notification:', error);
                                        }
                                    }, 1000); // Small delay to ensure permission is properly set
                                }
                            }).catch(error => {
                                console.error('Error requesting notification permission:', error);
                            });
                        } else if (Notification.permission === 'granted') {
                            // Already granted - ensure it's enabled
                            this.browserNotificationsEnabled = true;
                            console.log('Browser notifications are already enabled');
                        } else {
                            console.log('Notification permission denied');
                        }
                    } else {
                        console.log('Browser notifications are not supported');
                    }
                    
                    // Load initial notification count
                    this.fetchNotificationCount();
                    
                    // Check immediately on page load
                    this.checkForNewNotifications();
                    
                    // For super admins, also check for new event registrations
                    @if(Auth::check() && Auth::user()->isSuperAdmin())
                    this.lastEventRegistrationKey = '';
                    this.checkForNewEventRegistrations();
                    setInterval(() => this.checkForNewEventRegistrations(), 5000); // Check every 5 seconds
                    @endif
                    
                    // For all users, check for connection requests
                    @if(Auth::check())
                    this.checkForNewConnectionRequests();
                    setInterval(() => this.checkForNewConnectionRequests(), 7000); // Check every 7 seconds
                    @endif
                    
                    // Then check every 10 seconds for super admins, 15 seconds for others
                    @if(Auth::check() && Auth::user()->isSuperAdmin())
                    setInterval(() => this.checkForNewNotifications(), 10000); // 10 seconds for super admins
                    @else
                    setInterval(() => this.checkForNewNotifications(), 15000); // 15 seconds for regular users
                    @endif
                },
                
                fetchNotificationCount() {
                    fetch('{{ route('notifications.unread-count') }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        this.unreadCount = data.count || 0;
                    })
                    .catch(error => {
                        console.error('Error fetching notification count:', error);
                    });
                },
                
                checkForNewNotifications() {
                    const lastNotificationCount = this.unreadCount;
                    
                    fetch('{{ route('notifications.unread-count') }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        // Check if there are new notifications
                        if (data.count > lastNotificationCount && this.browserNotificationsEnabled) {
                            this.fetchAndShowNewNotifications();
                        }
                        this.unreadCount = data.count || 0;
                    })
                    .catch(error => {
                        console.error('Error checking for new notifications:', error);
                    });
                },
                
                fetchAndShowNewNotifications() {
                    // We're not showing browser popup notifications anymore
                    // This prevents duplicate notifications on page refresh
                    // Instead, we'll just update the notification count and dropdown
                    
                    fetch('{{ route('notifications.recent') }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        if (data.notifications && data.notifications.length > 0) {
                            // Update the notifications array
                            this.notifications = data.notifications;
                            // Update the unread count
                            this.unreadCount = data.unread_count || 0;
                            
                            // No toastr notification - just silently update the count badge
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching new notifications:', error);
                    });
                },
                
                loadNotifications() {
                    // Reset notifications
                    this.notifications = [];
                    
                    // Fetch notifications
                    fetch('{{ route('notifications.recent') }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        this.notifications = data.notifications || [];
                        this.unreadCount = data.unread_count || 0;
                        console.log('Loaded notifications:', this.notifications.length);
                    })
                    .catch(error => {
                        console.error('Error loading notifications:', error);
                        this.notifications = [];
                    });
                },
                
                markAllAsRead() {
                    fetch('{{ route('notifications.mark-all-read') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            this.unreadCount = 0;
                            this.notifications = this.notifications.map(n => ({...n, is_read: true}));
                            toastr.success('All notifications marked as read');
                        }
                    })
                    .catch(error => {
                        console.error('Error marking all as read:', error);
                        toastr.error('Failed to mark notifications as read');
                    });
                },
                
                checkForNewEventRegistrations() {
                    // Only for super admins
                    @if(Auth::check() && Auth::user()->isSuperAdmin())
                    fetch('{{ route('notifications.check-event-registrations') }}?last_key=' + (this.lastEventRegistrationKey || ''), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        console.log('Event registration check:', data);
                        
                        if (data.has_new && data.notification) {
                            // Update the last known key
                            this.lastEventRegistrationKey = data.key;
                            
                            // Show browser notification if permission is granted
                            if ('Notification' in window && Notification.permission === 'granted') {
                                try {
                                    // Create a unique ID for this notification
                                    const notificationId = data.notification.notification_id || ('event_reg_' + Date.now());
                                    
                                    // Check if this notification has already been shown
                                    if (!sessionStorage.getItem(notificationId)) {
                                        // Create the notification
                                        const notification = new Notification(data.notification.title, {
                                            body: data.notification.message,
                                            icon: '/favicon.ico',
                                            tag: notificationId,
                                            requireInteraction: false
                                        });
                                        
                                        console.log('Real-time event registration notification created');
                                        
                                        // Add click handler
                                        notification.onclick = function() {
                                            window.focus();
                                            if (data.notification.action_url) {
                                                window.location.href = data.notification.action_url;
                                            }
                                            this.close();
                                        };
                                        
                                        // Auto close after 15 seconds
                                        setTimeout(() => notification.close(), 15000);
                                        
                                        // Store in sessionStorage to prevent duplicate notifications
                                        sessionStorage.setItem(notificationId, 'shown');
                                        
                                        // Update notification count
                                        this.fetchNotificationCount();
                                    } else {
                                        console.log('Notification already shown, skipping');
                                    }
                                } catch (error) {
                                    console.error('Error creating notification:', error);
                                }
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error checking for event registrations:', error);
                    });
                    @endif
                },
                
                sendTestNotification() {
                    if ('Notification' in window) {
                        if (Notification.permission === 'granted') {
                            try {
                                // Create a test notification with current timestamp to make it unique
                                const timestamp = new Date().toLocaleTimeString();
                                const testNotification = new Notification('Test Notification (' + timestamp + ')', {
                                    body: 'This is a test notification to verify browser notifications are working.',
                                    icon: '/favicon.ico',
                                    requireInteraction: false, // Allow auto-close
                                    tag: 'test-' + Date.now() // Ensure unique tag
                                });
                                
                                // Auto-close after 10 seconds
                                setTimeout(() => testNotification.close(), 10000);
                                
                                testNotification.onclick = function() {
                                    window.focus();
                                    this.close();
                                };
                                
                                toastr.success('Test notification sent! Check your browser notifications.');
                            } catch (error) {
                                console.error('Error creating notification:', error);
                                toastr.error('Error creating notification: ' + error.message);
                            }
                        } else if (Notification.permission === 'default') {
                            // Request permission
                            toastr.info('Requesting notification permission...');
                            
                            Notification.requestPermission()
                                .then(permission => {
                                    if (permission === 'granted') {
                                        this.browserNotificationsEnabled = true;
                                        toastr.success('Permission granted! Sending test notification...');
                                        
                                        // Small delay before sending test notification
                                        setTimeout(() => this.sendTestNotification(), 1000);
                                    } else {
                                        toastr.warning('Browser notification permission not granted');
                                    }
                                })
                                .catch(error => {
                                    console.error('Error requesting permission:', error);
                                    toastr.error('Error requesting permission: ' + error.message);
                                });
                        } else {
                            // Permission denied
                            toastr.error('Browser notification permission denied. Please enable notifications in your browser settings.');
                        }
                    } else {
                        toastr.error('Browser notifications not supported in this browser');
                    }
                },
                
                checkForNewConnectionRequests() {
                    fetch('{{ route('notifications.check-connection-requests') }}?last_key=' + encodeURIComponent(this.lastConnectionRequestKey), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.has_new && data.notification && this.browserNotificationsEnabled) {
                            // Update the last known key
                            this.lastConnectionRequestKey = data.key;
                            
                            // Create a unique notification ID
                            const notificationId = data.notification.notification_id || ('conn_' + Date.now());
                            
                            // Check if this notification has already been shown
                            if (!sessionStorage.getItem(notificationId)) {
                                try {
                                    // Create the browser notification
                                    const notification = new Notification(data.notification.title, {
                                        body: data.notification.message,
                                        icon: '/favicon.ico',
                                        tag: notificationId,
                                        requireInteraction: true  // Require interaction for connection requests
                                    });
                                    
                                    console.log('Connection request notification created successfully');
                                    
                                    // Add click handler
                                    notification.onclick = function() {
                                        window.focus();
                                        if (data.notification.action_url) {
                                            window.location.href = data.notification.action_url;
                                        }
                                        this.close();
                                    };
                                    
                                    // Auto close after 30 seconds
                                    setTimeout(() => notification.close(), 30000);
                                    
                                    // Store in sessionStorage to prevent duplicate notifications
                                    sessionStorage.setItem(notificationId, 'shown');
                                    
                                    // Update notification count
                                    this.fetchNotificationCount();
                                } catch (error) {
                                    console.error('Error creating connection notification:', error);
                                }
                            } else {
                                console.log('Connection notification already shown, skipping');
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error checking for connection requests:', error);
                    });
                },
                
                // We've restored browser notification popups for event registrations
                // Using sessionStorage to prevent duplicates on page refresh
                // This ensures admins are notified of important events while avoiding duplicate notifications
            }));
        });
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo and Brand -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center hover:opacity-80 transition-opacity">
                        <i class="fas fa-graduation-cap text-2xl text-blue-600 mr-2"></i>
                        <span class="text-xl font-bold text-gray-900">Alumni Portal</span>
                    </a>
                </div>

                <!-- Desktop Navigation - Center -->
                <div class="hidden md:flex items-center space-x-1">
                    @auth
                        @if(auth()->user()->isSuperAdmin())
                            <a href="{{ route('admin.super.index') }}" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                                <i class="fas fa-tachometer-alt text-base mb-0.5"></i>
                                <span class="text-xs">Dashboard</span>
                            </a>
                        @elseif(auth()->user()->role === 'department_admin')
                            <a href="{{ route('admin.department.index') }}" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                                <i class="fas fa-tachometer-alt text-base mb-0.5"></i>
                                <span class="text-xs">Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                                <i class="fas fa-tachometer-alt text-base mb-0.5"></i>
                                <span class="text-xs">Dashboard</span>
                            </a>
                        @endif
                        <a href="/directory" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                            <i class="fas fa-users text-base mb-0.5"></i>
                            <span class="text-xs">Directory</span>
                        </a>
                        <a href="/events" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                            <i class="fas fa-calendar text-base mb-0.5"></i>
                            <span class="text-xs">Events</span>
                        </a>
                        <a href="/news" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                            <i class="fas fa-newspaper text-base mb-0.5"></i>
                            <span class="text-xs">News</span>
                        </a>
                        <div class="relative" x-data="{ postsOpen: false }">
                            <button @click="postsOpen = !postsOpen" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                                <i class="fas fa-pen-fancy text-base mb-0.5"></i>
                                <span class="text-xs">Posts <i class="fas fa-chevron-down text-[8px]"></i></span>
                            </button>
                            <div x-show="postsOpen" @click.away="postsOpen = false" class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                <a href="{{ route('posts.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-globe mr-2"></i> All Posts
                                </a>
                                @auth
                                <a href="{{ route('posts.my-posts') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i> My Posts
                                </a>
                                @if(auth()->user()->isAlumnus() || auth()->user()->isSuperAdmin())
                                <a href="{{ route('posts.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-plus mr-2"></i> Create Post
                                </a>
                                @endif
                                @endauth
                            </div>
                        </div>
                        <a href="/jobs" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                            <i class="fas fa-briefcase text-base mb-0.5"></i>
                            <span class="text-xs">Jobs</span>
                        </a>
                        
                        <!-- Admin Menu -->
                        @if(in_array(auth()->user()->role ?? '', ['super_admin', 'department_admin', 'chapter_admin']))
                        <div class="relative" x-data="{ adminOpen: false }">
                            <button @click="adminOpen = !adminOpen" class="text-gray-700 hover:text-blue-600 hover:bg-gray-50 px-3 py-2 rounded-lg text-sm font-medium flex flex-col items-center">
                                <i class="fas fa-cog text-base mb-0.5"></i>
                                <span class="text-xs">Admin <i class="fas fa-chevron-down text-[8px]"></i></span>
                            </button>
                            <div x-show="adminOpen" @click.away="adminOpen = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                @if(auth()->user()->role === 'super_admin')
                                <a href="/admin/institutions" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-university mr-2"></i> Institutions
                                </a>
                                <a href="{{ route('admin.posts.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-file-alt mr-2"></i> Manage Posts
                                </a>
                                @endif
                                
                                @if(auth()->user()->role === 'department_admin')
                                <a href="{{ route('admin.department.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-graduation-cap mr-2"></i> Department Dashboard
                                </a>
                                <a href="{{ route('admin.department.alumni') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user-graduate mr-2"></i> Department Alumni
                                </a>
                                <a href="{{ route('admin.department.events') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-calendar-alt mr-2"></i> Department Events
                                </a>
                                @else
                                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-users-cog mr-2"></i> Users
                                </a>
                                <a href="/admin/events" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-calendar-plus mr-2"></i> Manage Events
                                </a>
                                <a href="/admin/reports" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-chart-bar mr-2"></i> Reports
                                </a>
                                @endif
                            </div>
                        </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">Register</a>
                    @endauth
                </div>

                <!-- Right Side - Notifications & User Menu -->
                <div class="hidden md:flex items-center space-x-2">
                    @auth
                        <!-- Notifications -->
                        <div class="relative" x-data="notificationSystem" x-init="initNotifications()">
                            <button @click="
                                notificationOpen = !notificationOpen;
                                if (notificationOpen) {
                                    loadNotifications();
                                }
                            " class="relative text-gray-600 hover:text-blue-600 p-2 rounded-full hover:bg-gray-100 transition">
                                <i class="fas fa-bell text-xl"></i>
                                <span x-show="unreadCount > 0" x-text="unreadCount > 99 ? '99+' : unreadCount" 
                                      class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"></span>
                            </button>
                            
                            <!-- Notifications Dropdown -->
                            <div x-show="notificationOpen" @click.away="notificationOpen = false" 
                                 class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg py-1 z-50 max-h-96 overflow-y-auto">
                                <div class="px-4 py-2 border-b border-gray-200">
                                    <div class="flex items-center justify-between mb-2">
                                        <h3 class="text-sm font-medium text-gray-900">Notifications</h3>
                                        <a href="{{ route('notifications.index') }}" class="text-xs text-blue-600 hover:text-blue-800">View All</a>
                                    </div>
                                    @if(Auth::user()->isSuperAdmin())
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs text-gray-600">Browser Notifications</span>
                                        <button @click="
                                            if ('Notification' in window) {
                                                if (Notification.permission === 'granted') {
                                                    browserNotificationsEnabled = false;
                                                    // Note: Can't revoke permission programmatically
                                                    alert('To disable browser notifications, please use your browser settings.');
                                                } else {
                                                    Notification.requestPermission().then(permission => {
                                                        browserNotificationsEnabled = permission === 'granted';
                                                        if (permission === 'granted') {
                                                            new Notification('Alumni Portal', {
                                                                body: 'Browser notifications enabled successfully!',
                                                                icon: '/favicon.ico'
                                                            });
                                                        }
                                                    });
                                                }
                                            } else {
                                                alert('Browser notifications are not supported in this browser.');
                                            }
                                        " class="text-xs px-2 py-1 rounded"
                                        :class="browserNotificationsEnabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'"
                                        x-text="browserNotificationsEnabled ? 'Enabled' : 'Enable'">
                                        </button>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-600">Test Notification</span>
                                        <button @click="sendTestNotification()" class="text-xs px-2 py-1 rounded bg-blue-100 text-blue-800">
                                            Send Test
                                        </button>
                                    </div>
                                    @endif
                                </div>
                                
                                <div x-show="!notifications || notifications.length === 0" class="px-4 py-8 text-center">
                                    <i class="fas fa-bell-slash text-gray-400 text-2xl mb-2"></i>
                                    <p class="text-sm text-gray-500">No notifications</p>
                                </div>
                                <div x-show="unreadCount > 0 && notifications.length === 0" class="px-4 py-2 text-center">
                                    <button @click="
                                        fetch('{{ route('notifications.recent') }}', {
                                            headers: {
                                                'Accept': 'application/json',
                                                'X-Requested-With': 'XMLHttpRequest'
                                            }
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            notifications = data.notifications || [];
                                            unreadCount = data.unread_count || 0;
                                            console.log('Refreshed notifications:', notifications);
                                        })
                                        .catch(error => console.error('Error refreshing notifications:', error));
                                    " class="text-xs text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-sync-alt mr-1"></i> Refresh Notifications
                                    </button>
                                </div>
                                
                                <template x-for="notification in notifications" :key="notification.id">
                                    <div class="px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0" 
                                         :class="!notification.is_read ? 'bg-blue-50' : ''">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 mr-3">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                                     :class="notification.priority === 'high' ? 'bg-red-100 text-red-600' : 
                                                             notification.priority === 'medium' ? 'bg-blue-100 text-blue-600' : 
                                                             'bg-gray-100 text-gray-600'">
                                                    <i :class="notification.type_icon" class="text-xs"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900" x-text="notification.title"></p>
                                                <p class="text-xs text-gray-600 mt-1" x-text="notification.message"></p>
                                                <p class="text-xs text-gray-500 mt-1" x-text="notification.time_ago"></p>
                                            </div>
                                            <div x-show="!notification.is_read" class="flex-shrink-0 ml-2">
                                                <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                            </div>
                                        </div>
                                        <div x-show="notification.action_url" class="mt-2">
                                            <a :href="`/notifications/${notification.id}/click`" 
                                               class="text-xs text-blue-600 hover:text-blue-800">View Details</a>
                                        </div>
                                    </div>
                                </template>
                                
                                <div x-show="notifications.length > 0" class="px-4 py-2 border-t border-gray-200">
                                    <button @click="markAllAsRead()" class="w-full text-center text-xs text-blue-600 hover:text-blue-800 py-1">
                                        Mark All as Read
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- User Menu -->
                        <div class="relative" x-data="{ userOpen: false }">
                            <button @click="userOpen = !userOpen" class="flex items-center gap-2 text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded-full transition">
                                <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="text-left hidden lg:block">
                                    <p class="text-sm font-medium text-gray-900 leading-tight">{{ auth()->user()->name ?? 'User' }}</p>
                                    <p class="text-xs text-gray-500 leading-tight">{{ ucfirst(str_replace('_', ' ', auth()->user()->role ?? 'User')) }}</p>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                            </button>
                            <div x-show="userOpen" @click.away="userOpen = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 border border-gray-100">
                                <div class="px-4 py-2 border-b border-gray-100 lg:hidden">
                                    <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name ?? 'User' }}</p>
                                    <p class="text-xs text-gray-500">{{ auth()->user()->email ?? '' }}</p>
                                </div>
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-user mr-2 text-gray-400"></i> Profile
                                </a>
                                <a href="/settings" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-cog mr-2 text-gray-400"></i> Settings
                                </a>
                                <div class="border-t border-gray-100 mt-1 pt-1">
                                    <form method="POST" action="/logout" class="block">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 hover:text-blue-600 p-2">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div x-show="mobileMenuOpen" class="md:hidden bg-white border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1">
                @auth
                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.super.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Dashboard</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Dashboard</a>
                    @endif
                    <a href="/directory" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Directory</a>
                    <a href="/events" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Events</a>
                    <a href="/news" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">News</a>
                    <a href="{{ route('posts.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">All Posts</a>
                    @auth
                    <a href="{{ route('posts.my-posts') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md pl-6">My Posts</a>
                    @endauth
                    <a href="/jobs" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Jobs</a>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Login</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1">
        @if(Auth::check() && Auth::user()->isSuperAdmin())
        <div id="notification-test-panel" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; background: white; border: 1px solid #ccc; padding: 10px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h4 class="text-sm font-bold mb-2">Notification Testing</h4>
            <div class="mb-2">
                <span class="text-xs">Permission: </span>
                <span id="permission-status" class="text-xs font-bold">Checking...</span>
            </div>
            <button id="request-permission" class="bg-blue-500 text-white text-xs px-2 py-1 rounded mb-2">Request Permission</button>
            <button id="test-notification" class="bg-green-500 text-white text-xs px-2 py-1 rounded">Test Notification</button>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const permissionStatus = document.getElementById('permission-status');
                const requestPermissionBtn = document.getElementById('request-permission');
                const testNotificationBtn = document.getElementById('test-notification');
                
                // Update permission status
                function updatePermissionStatus() {
                    if ('Notification' in window) {
                        permissionStatus.textContent = Notification.permission;
                        permissionStatus.className = 'text-xs font-bold';
                        
                        if (Notification.permission === 'granted') {
                            permissionStatus.classList.add('text-green-600');
                            requestPermissionBtn.disabled = true;
                            requestPermissionBtn.classList.add('opacity-50');
                        } else if (Notification.permission === 'denied') {
                            permissionStatus.classList.add('text-red-600');
                        } else {
                            permissionStatus.classList.add('text-orange-600');
                        }
                    } else {
                        permissionStatus.textContent = 'Not supported';
                        permissionStatus.className = 'text-xs font-bold text-red-600';
                        requestPermissionBtn.disabled = true;
                        testNotificationBtn.disabled = true;
                    }
                }
                
                // Request permission
                requestPermissionBtn.addEventListener('click', function() {
                    if ('Notification' in window) {
                        Notification.requestPermission().then(function(permission) {
                            console.log('Permission response:', permission);
                            updatePermissionStatus();
                        });
                    }
                });
                
                // Test notification
                testNotificationBtn.addEventListener('click', function() {
                    if ('Notification' in window && Notification.permission === 'granted') {
                        const notification = new Notification('Test Notification', {
                            body: 'This is a test notification from the Alumni Portal.',
                            icon: '/favicon.ico'
                        });
                        
                        notification.onclick = function() {
                            window.focus();
                            this.close();
                        };
                        
                        setTimeout(() => notification.close(), 5000);
                    } else {
                        alert('Notification permission not granted. Please request permission first.');
                    }
                });
                
                // Initial update
                updatePermissionStatus();
            });
        </script>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Alumni Portal</h3>
                    <p class="text-gray-300">Connecting alumni, fostering relationships, and building stronger communities.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="/directory" class="hover:text-white">Alumni Directory</a></li>
                        <li><a href="/events" class="hover:text-white">Events</a></li>
                        <li><a href="/news" class="hover:text-white">News</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-white">Posts</a></li>
                        <li><a href="/jobs" class="hover:text-white">Job Board</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="{{ route('help') }}" class="hover:text-white">Help Center</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">Contact Us</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}" class="hover:text-white">Terms of Service</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-linkedin text-xl"></i></a>
                        <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-instagram text-xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} Alumni Portal. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- jQuery and Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- Browser Notification Handler - DIRECT APPROACH -->
    <script>
        // Run immediately without waiting for DOMContentLoaded
        (function() {
            console.log('DIRECT NOTIFICATION TEST - Running immediately');
            
            // Force request permission
            if ('Notification' in window) {
                console.log('Browser notifications are supported');
                console.log('Current permission status:', Notification.permission);
                
                // Always request permission to make sure
                Notification.requestPermission().then(function(permission) {
                    console.log('Permission response:', permission);
                    
                    if (permission === 'granted') {
                        // Check for browser notification from session
                        @if(session('browser_notification') && Auth::check() && Auth::user()->isSuperAdmin())
                        try {
                            console.log('Found browser_notification in session, showing it now...');
                            const notificationData = @json(session('browser_notification'));
                            
                            // Create a unique ID
                            const notificationId = notificationData.notification_id || ('event_reg_' + Date.now());
                            
                            // Check if this notification has already been shown
                            if (!sessionStorage.getItem(notificationId) || @json(session('show_notification_popup', false))) {
                                // Create the notification
                                const notification = new Notification(notificationData.title, {
                                    body: notificationData.message,
                                    icon: '/favicon.ico',
                                    tag: notificationId,
                                    requireInteraction: true  // Require interaction for event registrations
                                });
                                
                                console.log('Event registration notification created successfully');
                                
                                // Add click handler
                                notification.onclick = function() {
                                    window.focus();
                                    if (notificationData.action_url) {
                                        window.location.href = notificationData.action_url;
                                    }
                                    this.close();
                                };
                                
                                // Auto close after 30 seconds
                                setTimeout(() => notification.close(), 30000);
                                
                                // Store in sessionStorage to prevent duplicate notifications
                                sessionStorage.setItem(notificationId, 'shown');
                                
                                // Update notification count
                                setTimeout(() => {
                                    const notificationComponent = document.querySelector('[x-data="notificationSystem"]')?.__x?.$data;
                                    if (notificationComponent) {
                                        notificationComponent.fetchNotificationCount();
                                    }
                                }, 500);
                                
                                // Show a test notification 1 second later to ensure it works
                                @if(session('show_notification_popup', false))
                                setTimeout(() => {
                                    try {
                                        const testNotification = new Notification('Test Notification', {
                                            body: 'This is a test notification from the Alumni Portal.',
                                            icon: '/favicon.ico',
                                            requireInteraction: false
                                        });
                                        
                                        setTimeout(() => testNotification.close(), 5000);
                                    } catch (error) {
                                        console.error('Error creating test notification:', error);
                                    }
                                }, 1000);
                                @endif
                            } else {
                                console.log('Notification already shown, skipping');
                            }
                        } catch (error) {
                            console.error('Error creating notification:', error);
                            alert('Error creating notification: ' + error.message);
                        }
                        @endif
                    } else {
                        console.log('Permission not granted, cannot show notifications');
                        @if(Auth::check() && Auth::user()->isSuperAdmin() && session('browser_notification'))
                        alert('Browser notification permission not granted. Please enable notifications in your browser settings to receive event registration alerts.');
                        @endif
                    }
                }).catch(function(error) {
                    console.error('Error requesting permission:', error);
                });
            } else {
                console.log('Browser notifications are NOT supported');
                @if(Auth::check() && Auth::user()->isSuperAdmin() && session('browser_notification'))
                alert('Browser notifications are not supported in this browser.');
                @endif
            }
        })();
    </script>
    
    <!-- Removed duplicate toastr configuration -->

    <script>
        // Toastr configuration
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": true, // Prevent duplicate messages
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        
        // Display Laravel session messages as Toastr notifications
        @if(session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if(session('error'))
            toastr.error('{{ session('error') }}');
        @endif

        @if(session('warning'))
            toastr.warning('{{ session('warning') }}');
        @endif

        @if(session('info'))
            toastr.info('{{ session('info') }}');
        @endif
    </script>

    @stack('scripts')
    
    @yield('scripts')
</body>
</html>
