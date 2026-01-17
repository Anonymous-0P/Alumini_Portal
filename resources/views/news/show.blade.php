@extends('layouts.app')

@section('title', $news->title . ' - Alumni Portal')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2">
            <li>
                <a href="{{ route('news.index') }}" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-newspaper"></i>
                    <span class="ml-1">News</span>
                </a>
            </li>
            <li class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                <span class="text-gray-900 font-medium truncate max-w-xs">{{ Str::limit($news->title, 40) }}</span>
            </li>
        </ol>
    </nav>

    <!-- Article Card -->
    <article class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header Image -->
        <div class="h-64 bg-gradient-to-r from-blue-600 to-purple-600 relative">
            <div class="absolute top-4 left-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $news->category_color }}">
                    {{ $news->category_name }}
                </span>
            </div>
            @if($news->scope !== 'global')
            <div class="absolute top-4 right-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-90 text-gray-700">
                    <i class="fas fa-{{ $news->scope === 'department' ? 'building' : 'users' }} mr-1"></i>
                    {{ ucfirst($news->scope) }} Only
                </span>
            </div>
            @endif
        </div>

        <div class="p-8">
            <!-- Title -->
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $news->title }}</h1>

            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                @if($news->creator)
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold mr-3">
                        {{ strtoupper(substr($news->creator->first_name ?? 'A', 0, 1)) }}{{ strtoupper(substr($news->creator->last_name ?? '', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $news->creator->first_name }} {{ $news->creator->last_name }}</p>
                        <p class="text-xs text-gray-500">{{ $news->creator->role ?? 'Staff' }}</p>
                    </div>
                </div>
                @endif

                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    {{ $news->published_at ? $news->published_at->format('M d, Y') : 'Just now' }}
                </div>

                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-clock mr-2"></i>
                    {{ $news->published_at ? $news->published_at->diffForHumans() : 'Just now' }}
                </div>
            </div>

            <!-- Content -->
            <div class="prose max-w-none text-gray-700 leading-relaxed">
                {!! nl2br(e($news->content)) !!}
            </div>

            <!-- Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex flex-wrap gap-4">
                <a href="{{ route('news.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md font-medium transition">
                    <i class="fas fa-arrow-left mr-2"></i> Back to News
                </a>
                
                @if(auth()->user() && (auth()->user()->role === 'super_admin' || auth()->id() === $news->created_by))
                <a href="{{ route('news.edit', $news) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-medium transition">
                    <i class="fas fa-edit mr-2"></i> Edit Article
                </a>
                
                <form action="{{ route('news.destroy', $news) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this article?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md font-medium transition">
                        <i class="fas fa-trash mr-2"></i> Delete
                    </button>
                </form>
                @endif
            </div>
        </div>
    </article>

    <!-- Share Section -->
    <div class="mt-6 bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Share this article</h3>
        <div class="flex gap-3">
            <button onclick="shareOnTwitter()" class="p-2 bg-blue-400 hover:bg-blue-500 text-white rounded-full transition">
                <i class="fab fa-twitter"></i>
            </button>
            <button onclick="shareOnLinkedIn()" class="p-2 bg-blue-700 hover:bg-blue-800 text-white rounded-full transition">
                <i class="fab fa-linkedin-in"></i>
            </button>
            <button onclick="shareOnFacebook()" class="p-2 bg-blue-600 hover:bg-blue-700 text-white rounded-full transition">
                <i class="fab fa-facebook-f"></i>
            </button>
            <button onclick="copyLink()" class="p-2 bg-gray-500 hover:bg-gray-600 text-white rounded-full transition" id="copyBtn">
                <i class="fas fa-link"></i>
            </button>
        </div>
    </div>
</div>

<script>
    const articleUrl = encodeURIComponent(window.location.href);
    const articleTitle = encodeURIComponent('{{ $news->title }}');

    function shareOnTwitter() {
        window.open(`https://twitter.com/intent/tweet?url=${articleUrl}&text=${articleTitle}`, '_blank', 'width=600,height=400');
    }

    function shareOnLinkedIn() {
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${articleUrl}`, '_blank', 'width=600,height=400');
    }

    function shareOnFacebook() {
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${articleUrl}`, '_blank', 'width=600,height=400');
    }

    function copyLink() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            const btn = document.getElementById('copyBtn');
            btn.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-link"></i>';
            }, 2000);
        });
    }
</script>
@endsection
