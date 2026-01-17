<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\InstitutionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\PostManagementController;

// Include test routes
require __DIR__ . '/test.php';
require __DIR__ . '/simple-test.php';
require __DIR__ . '/html-test.php';
require __DIR__ . '/simple-mail-test.php';
require __DIR__ . '/direct-mail-test.php';
require __DIR__ . '/approval-test.php';

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Static pages
Route::get('/help', [PageController::class, 'helpCenter'])->name('help');
Route::get('/contact', [PageController::class, 'contactUs'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy');
Route::get('/terms-of-service', [PageController::class, 'termsOfService'])->name('terms');

// Test route for debugging JSON responses
Route::post('/test-json-response', function () {
    return response()->json(['success' => true, 'message' => 'Test successful']);
})->middleware(['web']);

// Direct API routes for post approval/rejection (bypassing complex middleware)
Route::post('/api/posts/{post}/reject', function (\Illuminate\Http\Request $request, \App\Models\Post $post) {
    $reason = $request->input('reason', '');
    
    if (empty($reason) || strlen($reason) < 5) {
        return response()->json([
            'success' => false,
            'message' => 'Rejection reason must be at least 5 characters.'
        ]);
    }

    $post->status = 'rejected';
    $post->approved_by = auth()->id();
    $post->rejected_reason = $reason;
    $post->rejected_at = now();
    $post->save();

    return response()->json([
        'success' => true,
        'message' => 'Post rejected successfully!'
    ]);
})->middleware(['web', 'auth']);

Route::post('/api/posts/{post}/approve', function (\Illuminate\Http\Request $request, \App\Models\Post $post) {
    $post->status = 'approved';
    $post->approved_by = auth()->id();
    $post->approved_at = now();
    $post->save();

    return response()->json([
        'success' => true,
        'message' => 'Post approved successfully!'
    ]);
})->middleware(['web', 'auth']);

// Authentication routes - apply tenant middleware to ensure current_institution is available
Route::middleware(['tenant'])->group(function() {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/registration/pending', [RegisterController::class, 'showPendingPage'])->name('registration.pending');

    // Forgot Password routes
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendTemporaryPassword'])->name('password.send-temporary');

    // AJAX routes for registration
    Route::post('/ajax/validate-usn', [RegisterController::class, 'validateUsn'])->name('ajax.validate-usn');
    Route::get('/ajax/departments', [RegisterController::class, 'getDepartments'])->name('ajax.departments');
    Route::post('/ajax/login', [LoginController::class, 'ajaxLogin'])->name('ajax.login');
});

// Protected routes (requires authentication and tenant)
Route::middleware(['auth', 'tenant'])->group(function(){
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Events
    Route::get('/events', [\App\Http\Controllers\EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [\App\Http\Controllers\EventController::class, 'create'])->name('events.create');
    Route::post('/events', [\App\Http\Controllers\EventController::class, 'store'])->name('events.store');
    Route::get('/events/past', [\App\Http\Controllers\EventController::class, 'pastEvents'])->name('events.past');
    Route::get('/events/my-events', [\App\Http\Controllers\EventController::class, 'myEvents'])->name('events.my');
    Route::get('/events/{event}', [\App\Http\Controllers\EventController::class, 'show'])->name('events.show');
    Route::get('/events/{event}/edit', [\App\Http\Controllers\EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [\App\Http\Controllers\EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [\App\Http\Controllers\EventController::class, 'destroy'])->name('events.destroy');
    Route::post('/events/{event}/rsvp', [\App\Http\Controllers\EventController::class, 'rsvp'])->name('events.rsvp');
    Route::delete('/events/{event}/rsvp', [\App\Http\Controllers\EventController::class, 'cancelRsvp'])->name('events.cancel-rsvp');
    
    // Event Stories
    Route::get('/events/{event}/stories', [\App\Http\Controllers\EventStoryController::class, 'index'])->name('events.stories.index');
    Route::get('/events/{event}/stories/create', [\App\Http\Controllers\EventStoryController::class, 'create'])->name('events.stories.create');
    Route::post('/events/{event}/stories', [\App\Http\Controllers\EventStoryController::class, 'store'])->name('events.stories.store');
    Route::get('/events/{event}/stories/{story}', [\App\Http\Controllers\EventStoryController::class, 'show'])->name('events.stories.show');
    Route::delete('/events/{event}/stories/{story}', [\App\Http\Controllers\EventStoryController::class, 'destroy'])->name('events.stories.destroy');
    Route::post('/events/{event}/stories/{story}/like', [\App\Http\Controllers\EventStoryController::class, 'like'])->name('events.stories.like');
    // Event Registration Management (Super Admin only)
    Route::get('events/{event}/registrations', [EventController::class, 'manageRegistrations'])->name('events.registrations')->middleware('role:super_admin');
    Route::patch('events/{event}/registrations/{rsvp}', [EventController::class, 'updateRegistration'])->name('events.update-registration')->middleware('role:super_admin');
    
    // News
    Route::get('/news', [\App\Http\Controllers\NewsController::class, 'index'])->name('news.index');
    Route::get('/news/create', [\App\Http\Controllers\NewsController::class, 'create'])->name('news.create');
    Route::post('/news', [\App\Http\Controllers\NewsController::class, 'store'])->name('news.store');
    Route::get('/news/{news}', [\App\Http\Controllers\NewsController::class, 'show'])->name('news.show');
    Route::get('/news/{news}/edit', [\App\Http\Controllers\NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{news}', [\App\Http\Controllers\NewsController::class, 'update'])->name('news.update');
    Route::delete('/news/{news}', [\App\Http\Controllers\NewsController::class, 'destroy'])->name('news.destroy');
    
    // Jobs
    Route::resource('jobs', JobController::class);
    Route::post('jobs/{job}/toggle-status', [JobController::class, 'toggleStatus'])->name('jobs.toggle-status');
    Route::post('jobs/{job}/toggle-featured', [JobController::class, 'toggleFeatured'])->name('jobs.toggle-featured');
    
    // Job Applications (Alumni)
    Route::post('jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply');
    Route::delete('applications/{application}/withdraw', [JobController::class, 'withdrawApplication'])->name('applications.withdraw');
    
    // Job Applications Management (Super Admin only)
    Route::get('jobs/{job}/applicants', [JobController::class, 'applicants'])->name('jobs.applicants')->middleware('role:super_admin');
    
    // Notifications
    Route::get('notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('notifications/recent', [App\Http\Controllers\NotificationController::class, 'getRecent'])->name('notifications.recent');
    Route::get('notifications/check-event-registrations', [App\Http\Controllers\NotificationController::class, 'checkNewEventRegistrations'])->name('notifications.check-event-registrations');
    Route::get('notifications/check-connection-requests', [App\Http\Controllers\NotificationController::class, 'checkNewConnectionRequests'])->name('notifications.check-connection-requests');
    Route::post('notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::post('notifications/{notification}/mark-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('notifications/{notification}/mark-unread', [App\Http\Controllers\NotificationController::class, 'markAsUnread'])->name('notifications.mark-unread');
    Route::get('notifications/{notification}/click', [App\Http\Controllers\NotificationController::class, 'handleClick'])->name('notifications.click');
    Route::delete('notifications/{notification}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    
    // View other user's profile
    Route::get('/user/{user}', [ProfileController::class, 'viewUser'])->name('profile.view');
    Route::get('/user/{user}/edit', [ProfileController::class, 'editUser'])->name('profile.edit-user');
    Route::put('/user/{user}', [ProfileController::class, 'updateUser'])->name('profile.update-user');
    
    // Directory routes
    Route::get('/directory', [DirectoryController::class, 'index'])->name('directory.index');
    Route::get('/directory/search', [DirectoryController::class, 'search'])->name('directory.search');
    
    // Connection routes
    Route::get('/connections', [ConnectionController::class, 'index'])->name('connections.index');
    Route::post('/connections/send', [ConnectionController::class, 'sendRequest'])->name('connections.send');
    Route::post('/connections/{connection}/accept', [ConnectionController::class, 'acceptRequest'])->name('connections.accept');
    Route::post('/connections/{connection}/reject', [ConnectionController::class, 'rejectRequest'])->name('connections.reject');
    
    // Posts routes
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/my-posts', [PostController::class, 'myPosts'])->name('posts.my-posts');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create')->middleware('role:alumnus,super_admin');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store')->middleware('role:alumnus,super_admin');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    
    // Post likes
    Route::post('/posts/{post}/like', [PostController::class, 'toggleLike'])->name('posts.like');
    Route::get('/posts/{post}/likes', [PostController::class, 'getLikes'])->name('posts.likes');
    
    // Post comments
    Route::get('/posts/{post}/comments', [PostController::class, 'getComments'])->name('posts.comments');
    Route::post('/posts/{post}/comments', [PostController::class, 'addComment'])->name('posts.comments.store');
    Route::delete('/posts/{post}/comments/{comment}', [PostController::class, 'deleteComment'])->name('posts.comments.destroy');
});

// Admin routes (role protected)
Route::middleware(['auth', 'tenant'])->prefix('admin')->group(function(){
    // General admin panel
    Route::get('/', function(){ return view('admin.index'); })->name('admin.index');
    
    // User management
    Route::get('users/export', [UserController::class, 'export'])->name('admin.users.export');
    Route::post('users/bulk-action', [UserController::class, 'bulkAction'])->name('admin.users.bulk-action');
    Route::post('users/{user}/approve', [UserController::class, 'approve'])->name('admin.users.approve');
    Route::post('users/{user}/reject', [UserController::class, 'reject'])->name('admin.users.reject');
    Route::post('users/{user}/toggle-suspension', [UserController::class, 'toggleSuspension'])->name('admin.users.toggle-suspension');
    Route::resource('users', UserController::class, ['as' => 'admin']);
    
    // Super admin only
    Route::middleware(['role:super_admin'])->group(function(){
        Route::get('/super', function(){ 
            $institutions = \App\Models\Institution::with('users')->latest()->limit(5)->get();
            $totalInstitutions = \App\Models\Institution::count();
            $totalEvents = \App\Models\Event::count();
            $totalJobs = \App\Models\Job::where('institution_id', app('current_institution'))->approved()->count();
            return view('admin.super.index', compact('institutions', 'totalInstitutions', 'totalEvents', 'totalJobs')); 
        })->name('admin.super.index');
        Route::resource('institutions', InstitutionController::class, ['as' => 'admin']);
        
        // Settings routes
        Route::get('/settings/security', function() {
            return view('admin.settings.security');
        })->name('admin.settings.security');
        
        // Analytics route
        Route::get('/analytics', function() {
            $stats = [
                'total_users' => \App\Models\User::count(),
                'active_users' => \App\Models\User::where('status', 'approved')->count(),
                'total_posts' => \App\Models\Post::count(),
                'approved_posts' => \App\Models\Post::where('status', 'approved')->count(),
                'total_events' => \App\Models\Event::count(),
                'total_connections' => \App\Models\Connection::where('status', 'accepted')->count(),
            ];
            return view('admin.analytics', compact('stats'));
        })->name('admin.analytics');
        
        // Backup route
        Route::get('/backup', function() {
            return view('admin.backup');
        })->name('admin.backup');
        
        // Post management (new comprehensive panel)
        Route::prefix('posts')->name('admin.posts.')->group(function() {
            Route::get('/', [PostManagementController::class, 'index'])->name('index');
            Route::get('export', [PostManagementController::class, 'export'])->name('export');
            Route::post('{post}/approve', [PostManagementController::class, 'approve'])->where('post', '[0-9]+')->name('approve');
            Route::post('{post}/reject', [PostManagementController::class, 'reject'])->where('post', '[0-9]+')->name('reject');
            Route::get('{post}', [PostManagementController::class, 'show'])->where('post', '[0-9]+')->name('show');
        });
        
        // Legacy post approval management (kept for backward compatibility)
        Route::get('/posts/pending', [PostController::class, 'pending'])->name('posts.pending');
        Route::post('/posts/{post}/approve', [PostController::class, 'approve'])->name('posts.approve');
        Route::post('/posts/{post}/reject', [PostController::class, 'reject'])->name('posts.reject');
        
        // Job approval management
        Route::get('/jobs/pending', [JobController::class, 'pending'])->name('admin.jobs.pending');
        Route::post('/jobs/{job}/approve', [JobController::class, 'approve'])->name('admin.jobs.approve');
        Route::post('/jobs/{job}/reject', [JobController::class, 'reject'])->name('admin.jobs.reject');
    });
    
    // Department admin
    Route::middleware(['role:department_admin'])->group(function(){
        Route::get('/department', [\App\Http\Controllers\Admin\DepartmentController::class, 'index'])->name('admin.department.index');
        Route::get('/department/alumni', [\App\Http\Controllers\Admin\DepartmentController::class, 'alumni'])->name('admin.department.alumni');
        Route::get('/department/events', [\App\Http\Controllers\Admin\DepartmentController::class, 'events'])->name('admin.department.events');
        Route::get('/department/events/{event}/attendees', [\App\Http\Controllers\Admin\DepartmentController::class, 'eventAttendees'])->name('admin.department.event.attendees');
        Route::get('/department/approvals', [\App\Http\Controllers\Admin\DepartmentController::class, 'approvals'])->name('admin.department.approvals');
        
        // Event CRUD operations for department admins
        Route::resource('events', \App\Http\Controllers\Admin\EventController::class, ['as' => 'admin']);
    });
});
