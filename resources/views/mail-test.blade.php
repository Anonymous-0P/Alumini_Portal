@extends('layouts.app')

@section('title', 'Mail Test - Alumni Portal')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <h1 class="text-2xl font-bold mb-4">Mail Configuration Test</h1>
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif
            
            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-2">Current Mail Configuration</h2>
                <div class="bg-gray-100 p-4 rounded">
                    <table class="w-full">
                        <tbody>
                            @foreach($mailConfig as $key => $value)
                                <tr>
                                    <td class="py-2 font-medium">{{ ucfirst(str_replace('_', ' ', $key)) }}</td>
                                    <td class="py-2">{{ $value ?? 'Not set' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-2">PHP Information</h2>
                <div class="bg-gray-100 p-4 rounded">
                    <table class="w-full">
                        <tbody>
                            @foreach($phpInfo as $key => $value)
                                <tr>
                                    <td class="py-2 font-medium">{{ ucfirst(str_replace('_', ' ', $key)) }}</td>
                                    <td class="py-2">
                                        @if(is_bool($value))
                                            <span class="{{ $value ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $value ? 'Yes' : 'No' }}
                                            </span>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div>
                <h2 class="text-xl font-semibold mb-2">Send Test Email</h2>
                <form action="{{ route('mail.test.send') }}" method="POST" class="bg-gray-100 p-4 rounded">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" id="email" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Email Type</label>
                        <select name="type" id="type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="approval">Admin Approval Notification</option>
                            <option value="approved">User Approved Notification</option>
                            <option value="rejected">User Rejected Notification</option>
                        </select>
                    </div>
                    
                    <div>
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Send Test Email
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="mt-6 space-y-2">
                <div>
                    <a href="{{ route('mail.test.log') }}" class="text-blue-600 hover:text-blue-800">
                        View Mail Log Entries
                    </a>
                </div>
                <div>
                    <a href="/simple-test-email?email={{ urlencode(auth()->user() ? auth()->user()->email : 'test@example.com') }}" class="text-blue-600 hover:text-blue-800" target="_blank">
                        Try Simple Email Test (Plain Text)
                    </a>
                    <span class="text-sm text-gray-500 ml-2">(Opens in new tab)</span>
                </div>
                <div>
                    <a href="/html-test-email?email={{ urlencode(auth()->user() ? auth()->user()->email : 'test@example.com') }}" class="text-blue-600 hover:text-blue-800" target="_blank">
                        Try HTML Email Test
                    </a>
                    <span class="text-sm text-gray-500 ml-2">(Opens in new tab)</span>
                </div>
                <div>
                    <a href="/simple-mail-test?email={{ urlencode(auth()->user() ? auth()->user()->email : 'test@example.com') }}" class="text-blue-600 hover:text-blue-800" target="_blank">
                        Try Simple Mail Test (No Model Serialization)
                    </a>
                    <span class="text-sm text-gray-500 ml-2">(Opens in new tab)</span>
                </div>
            </div>
        </div>
        
        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Common Email Issues & Solutions</h2>
            
            <div class="space-y-4">
                <div>
                    <h3 class="font-medium text-lg">1. SMTP Connection Failed</h3>
                    <p class="text-gray-700">
                        Check if your SMTP server is accessible from your hosting environment. Some hosting providers block outgoing SMTP connections.
                    </p>
                    <p class="text-gray-700 mt-1">
                        Solution: Use your hosting provider's SMTP server or a third-party service like Mailgun, SendGrid, or Amazon SES.
                    </p>
                </div>
                
                <div>
                    <h3 class="font-medium text-lg">2. Authentication Failed</h3>
                    <p class="text-gray-700">
                        Your SMTP username or password might be incorrect.
                    </p>
                    <p class="text-gray-700 mt-1">
                        Solution: Double-check your credentials. For Gmail, you might need to use an App Password instead of your regular password.
                    </p>
                </div>
                
                <div>
                    <h3 class="font-medium text-lg">3. SSL/TLS Issues</h3>
                    <p class="text-gray-700">
                        Your server might not support the encryption method required by your mail provider.
                    </p>
                    <p class="text-gray-700 mt-1">
                        Solution: Try changing MAIL_ENCRYPTION to 'tls' or 'ssl' in your .env file.
                    </p>
                </div>
                
                <div>
                    <h3 class="font-medium text-lg">4. Port Blocked</h3>
                    <p class="text-gray-700">
                        Your hosting provider might be blocking the SMTP port you're trying to use.
                    </p>
                    <p class="text-gray-700 mt-1">
                        Solution: Try alternative ports (587, 465, 25) or contact your hosting provider.
                    </p>
                </div>
                
                <div>
                    <h3 class="font-medium text-lg">5. Temporary Workaround</h3>
                    <p class="text-gray-700">
                        If you can't resolve SMTP issues, you can temporarily switch to the 'log' driver to continue development.
                    </p>
                    <p class="text-gray-700 mt-1">
                        Solution: Set MAIL_MAILER=log in your .env file. Emails will be written to the log file instead of being sent.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
