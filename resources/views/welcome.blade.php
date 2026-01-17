@extends('layouts.app')

@section('title', 'Welcome - Alumni Portal')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-blue-600 to-purple-700 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                        <span class="block">Connect with your</span>
                        <span class="block text-yellow-300">Alumni Network</span>
                    </h1>
                    <p class="mt-3 text-base text-blue-100 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Join thousands of alumni building meaningful connections, sharing opportunities, and creating lasting impact together.
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="{{ route('register') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-700 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10">
                                Join Network
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="{{ route('login') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-500 hover:bg-blue-600 md:py-4 md:text-lg md:px-10">
                                Sign In
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <div class="h-56 w-full bg-gradient-to-br from-blue-400 to-purple-500 sm:h-72 md:h-96 lg:w-full lg:h-full flex items-center justify-center">
            <div class="text-center text-white">
                <i class="fas fa-graduation-cap text-8xl mb-4 opacity-20"></i>
                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="bg-white bg-opacity-10 rounded-lg p-4">
                        <div class="text-2xl font-bold">5,000+</div>
                        <div class="text-sm">Alumni</div>
                    </div>
                    <div class="bg-white bg-opacity-10 rounded-lg p-4">
                        <div class="text-2xl font-bold">50+</div>
                        <div class="text-sm">Countries</div>
                    </div>
                    <div class="bg-white bg-opacity-10 rounded-lg p-4">
                        <div class="text-2xl font-bold">200+</div>
                        <div class="text-sm">Events</div>
                    </div>
                    <div class="bg-white bg-opacity-10 rounded-lg p-4">
                        <div class="text-2xl font-bold">1,000+</div>
                        <div class="text-sm">Connections</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Features</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Everything you need to stay connected
            </p>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Our platform provides comprehensive tools for alumni engagement, networking, and professional growth.
            </p>
        </div>

        <div class="mt-10">
            <div class="space-y-10 md:space-y-0 md:grid md:grid-cols-2 md:gap-x-8 md:gap-y-10">
                <!-- Feature 1: User Management -->
                <div class="relative">
                    <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <p class="ml-16 text-lg leading-6 font-medium text-gray-900">User & Administration Management</p>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Role-based access control with approval workflows. Manage alumni registrations, portal branding, and comprehensive admin dashboards.
                    </dd>
                </div>

                <!-- Feature 2: Community -->
                <div class="relative">
                    <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-green-500 text-white">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Community & Engagement</p>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Alumni directory with advanced search, story sharing, news announcements, photo galleries, and chapter management.
                    </dd>
                </div>

                <!-- Feature 3: Events -->
                <div class="relative">
                    <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-purple-500 text-white">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Events & Mentorship</p>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Event creation and management with RSVP workflows, mentorship matching, and automated reminders.
                    </dd>
                </div>

                <!-- Feature 4: Career -->
                <div class="relative">
                    <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-yellow-500 text-white">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Career & Reports</p>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Job opportunities board, annual engagement reports, and comprehensive analytics for institutional insights.
                    </dd>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="bg-blue-600">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                Trusted by alumni worldwide
            </h2>
            <p class="mt-3 text-xl text-blue-200 sm:mt-4">
                Join a thriving community of professionals making a difference
            </p>
        </div>
        <dl class="mt-10 text-center sm:max-w-3xl sm:mx-auto sm:grid sm:grid-cols-3 sm:gap-8">
            <div class="flex flex-col">
                <dt class="order-2 mt-2 text-lg leading-6 font-medium text-blue-200">Alumni Connected</dt>
                <dd class="order-1 text-5xl font-extrabold text-white">5,000+</dd>
            </div>
            <div class="flex flex-col mt-10 sm:mt-0">
                <dt class="order-2 mt-2 text-lg leading-6 font-medium text-blue-200">Events Organized</dt>
                <dd class="order-1 text-5xl font-extrabold text-white">200+</dd>
            </div>
            <div class="flex flex-col mt-10 sm:mt-0">
                <dt class="order-2 mt-2 text-lg leading-6 font-medium text-blue-200">Job Opportunities</dt>
                <dd class="order-1 text-5xl font-extrabold text-white">1,500+</dd>
            </div>
        </dl>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-gray-50">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:py-16 lg:px-8 lg:flex lg:items-center lg:justify-between">
        <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
            <span class="block">Ready to reconnect?</span>
            <span class="block text-blue-600">Start your alumni journey today.</span>
        </h2>
        <div class="mt-8 flex lg:mt-0 lg:flex-shrink-0">
            <div class="inline-flex rounded-md shadow">
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    Get started
                </a>
            </div>
            <div class="ml-3 inline-flex rounded-md shadow">
                <a href="/directory" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-50">
                    Browse Alumni
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
