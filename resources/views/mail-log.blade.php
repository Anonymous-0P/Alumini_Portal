@extends('layouts.app')

@section('title', 'Mail Log - Alumni Portal')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow-md rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold">Mail Log Entries</h1>
                <a href="{{ route('mail.test') }}" class="text-blue-600 hover:text-blue-800">
                    Back to Mail Test
                </a>
            </div>
            
            <div class="bg-gray-100 p-4 rounded overflow-auto" style="max-height: 600px;">
                <pre class="text-xs">{{ $logContent }}</pre>
            </div>
            
            <div class="mt-4 text-sm text-gray-600">
                <p>Showing mail-related log entries from Laravel log file.</p>
                <p>If using the 'log' mail driver, sent emails will appear here.</p>
            </div>
        </div>
    </div>
</div>
@endsection
