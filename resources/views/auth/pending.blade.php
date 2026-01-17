@extends('layouts.app')

@section('title', 'Registration Pending - Alumni Portal')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <div class="mx-auto h-24 w-24 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-3xl"></i>
            </div>
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Registration Submitted
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Your account is pending approval
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            @if(session('user_name'))
                <div class="mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Hello, {{ session('user_name') }}!</h3>
                    <p class="text-sm text-gray-600">Registration email: {{ session('user_email') }}</p>
                </div>
            @endif

            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-blue-600 text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <h4 class="text-sm font-medium text-gray-900">Registration Received</h4>
                        <p class="text-sm text-gray-600">Your registration has been successfully submitted.</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-6 h-6 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600 text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <h4 class="text-sm font-medium text-gray-900">Pending Review</h4>
                        <p class="text-sm text-gray-600">Your application is being reviewed by the department admin.</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-envelope text-gray-400 text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <h4 class="text-sm font-medium text-gray-500">Email Notification</h4>
                        <p class="text-sm text-gray-500">You'll receive an email once your account is approved.</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">What happens next?</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li>Department admin will verify your USN and graduation details</li>
                                <li>You'll receive an email notification about approval status</li>
                                <li>Once approved, you can log in and access the alumni portal</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600 mb-4">
                    Approval typically takes 1-2 business days
                </p>
                <div class="space-y-2">
                    <a href="{{ route('login') }}" 
                       class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Try Login
                    </a>
                    <a href="{{ route('home') }}" 
                       class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center">
            <p class="text-xs text-gray-500">
                Need help? Contact your department admin or 
                <a href="mailto:support@alumni-portal.com" class="text-blue-600 hover:text-blue-500">
                    support@alumni-portal.com
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
