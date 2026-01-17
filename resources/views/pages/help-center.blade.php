@extends('layouts.app')

@section('title', 'Help Center - Alumni Portal')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="container mx-auto px-4 max-w-5xl">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                <i class="fas fa-question-circle text-3xl text-blue-600"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Help Center</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Find answers to common questions and learn how to make the most of the Alumni Portal.
            </p>
        </div>

        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto mb-12">
            <div class="relative">
                <input type="text" 
                       placeholder="Search for help articles..." 
                       class="w-full px-6 py-4 pl-14 text-lg border border-gray-200 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <a href="#getting-started" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition group">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-green-200 transition">
                    <i class="fas fa-rocket text-green-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Getting Started</h3>
                <p class="text-gray-600 text-sm">Learn the basics of using the Alumni Portal</p>
            </a>
            
            <a href="#account" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition group">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-purple-200 transition">
                    <i class="fas fa-user-cog text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Account Settings</h3>
                <p class="text-gray-600 text-sm">Manage your profile and preferences</p>
            </a>
            
            <a href="#connections" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition group">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-200 transition">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Connections</h3>
                <p class="text-gray-600 text-sm">Connect with fellow alumni</p>
            </a>
        </div>

        <!-- FAQ Sections -->
        <div class="space-y-8">
            <!-- Getting Started -->
            <section id="getting-started" class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-rocket"></i> Getting Started
                    </h2>
                </div>
                <div class="divide-y divide-gray-100">
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">How do I create an account?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>To create an account on the Alumni Portal:</p>
                            <ol class="list-decimal list-inside mt-2 space-y-2">
                                <li>Click the "Register" button on the homepage</li>
                                <li>Fill in your personal details including name, email, and graduation year</li>
                                <li>Create a secure password</li>
                                <li>Verify your email address by clicking the link sent to your inbox</li>
                                <li>Complete your profile with additional information</li>
                            </ol>
                        </div>
                    </div>
                    
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">What features are available to alumni?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>As a verified alumni member, you have access to:</p>
                            <ul class="list-disc list-inside mt-2 space-y-2">
                                <li><strong>Directory:</strong> Search and connect with fellow alumni</li>
                                <li><strong>Posts:</strong> Share updates and news with the community</li>
                                <li><strong>Events:</strong> View and register for alumni events</li>
                                <li><strong>Connections:</strong> Build your professional network</li>
                                <li><strong>Notifications:</strong> Stay updated on activities</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">How long does account verification take?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>Account verification typically takes 24-48 hours. Our admin team reviews each registration to ensure the authenticity of alumni members. You will receive an email notification once your account is verified.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Account Settings -->
            <section id="account" class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-user-cog"></i> Account Settings
                    </h2>
                </div>
                <div class="divide-y divide-gray-100">
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">How do I update my profile information?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>To update your profile:</p>
                            <ol class="list-decimal list-inside mt-2 space-y-2">
                                <li>Click on your name/avatar in the top right corner</li>
                                <li>Select "My Profile" from the dropdown menu</li>
                                <li>Click the "Edit Profile" button</li>
                                <li>Update your information and click "Save Changes"</li>
                            </ol>
                        </div>
                    </div>
                    
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">How do I change my password?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>To change your password:</p>
                            <ol class="list-decimal list-inside mt-2 space-y-2">
                                <li>Go to your Profile page</li>
                                <li>Scroll down to the "Change Password" section</li>
                                <li>Enter your current password</li>
                                <li>Enter and confirm your new password</li>
                                <li>Click "Update Password"</li>
                            </ol>
                        </div>
                    </div>
                    
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">How do I upload a profile picture?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>To upload or change your profile picture:</p>
                            <ol class="list-decimal list-inside mt-2 space-y-2">
                                <li>Go to your Profile page</li>
                                <li>Click on your current avatar/photo</li>
                                <li>Select a new image from your device</li>
                                <li>Crop the image if needed</li>
                                <li>Click "Save" to update</li>
                            </ol>
                            <p class="mt-2 text-sm text-gray-500">Supported formats: JPG, PNG, GIF. Maximum size: 5MB.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Connections -->
            <section id="connections" class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-users"></i> Connections
                    </h2>
                </div>
                <div class="divide-y divide-gray-100">
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">How do I connect with other alumni?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>To connect with fellow alumni:</p>
                            <ol class="list-decimal list-inside mt-2 space-y-2">
                                <li>Go to the Directory page</li>
                                <li>Search for alumni by name, batch year, or department</li>
                                <li>Click on "Connect" button on their profile card</li>
                                <li>Wait for them to accept your connection request</li>
                            </ol>
                        </div>
                    </div>
                    
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">How do I view my connection requests?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>To view pending connection requests:</p>
                            <ol class="list-decimal list-inside mt-2 space-y-2">
                                <li>Click on "Connections" in the navigation menu</li>
                                <li>Select the "Pending Requests" tab</li>
                                <li>You can Accept or Reject each request</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Posts -->
            <section id="posts" class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-edit"></i> Posts & Content
                    </h2>
                </div>
                <div class="divide-y divide-gray-100">
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">How do I create a post?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>To create a new post:</p>
                            <ol class="list-decimal list-inside mt-2 space-y-2">
                                <li>Navigate to the Posts page</li>
                                <li>Click the "Create Post" button</li>
                                <li>Add a title (optional) and your content</li>
                                <li>Attach an image if desired</li>
                                <li>Click "Submit Post"</li>
                            </ol>
                            <p class="mt-2 text-sm text-gray-500">Note: Posts require admin approval before being visible to others.</p>
                        </div>
                    </div>
                    
                    <div class="p-6" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between text-left">
                            <span class="font-medium text-gray-900">Why is my post pending approval?</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" x-transition class="mt-4 text-gray-600">
                            <p>All posts from alumni members go through an approval process to ensure content quality and appropriateness. An administrator will review your post and either approve or provide feedback. You'll receive a notification once a decision is made.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Still Need Help -->
        <div class="mt-12 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-8 text-center text-white">
            <h2 class="text-2xl font-bold mb-4">Still need help?</h2>
            <p class="text-blue-100 mb-6">Can't find what you're looking for? Our support team is here to help.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg hover:bg-blue-50 transition">
                <i class="fas fa-envelope"></i> Contact Support
            </a>
        </div>
    </div>
</div>
@endsection
