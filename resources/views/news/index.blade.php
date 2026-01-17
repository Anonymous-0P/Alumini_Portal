@extends('layouts.app')

@section('title', 'News & Announcements - Alumni Portal')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">News & Announcements</h1>
            <p class="mt-2 text-gray-600">Stay updated with the latest alumni news and institutional announcements</p>
        </div>
        @if(in_array(auth()->user()->role ?? '', ['super_admin', 'department_admin', 'chapter_admin']))
        <a href="{{ route('news.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            <i class="fas fa-plus mr-2"></i>Create Post
        </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-3" x-data="{ activeCategory: 'all' }">
            <!-- Categories Filter -->
            <div class="mb-6">
                <div class="flex flex-wrap gap-2">
                    <button @click="activeCategory = 'all'" 
                            :class="{ 'bg-blue-600 text-white': activeCategory === 'all', 'bg-white text-gray-700 hover:bg-gray-50': activeCategory !== 'all' }"
                            class="px-4 py-2 rounded-full text-sm font-medium border border-gray-300">
                        All News
                    </button>
                    <button @click="activeCategory = 'institutional'" 
                            :class="{ 'bg-blue-600 text-white': activeCategory === 'institutional', 'bg-white text-gray-700 hover:bg-gray-50': activeCategory !== 'institutional' }"
                            class="px-4 py-2 rounded-full text-sm font-medium border border-gray-300">
                        Institutional
                    </button>
                    <button @click="activeCategory = 'alumni-success'" 
                            :class="{ 'bg-blue-600 text-white': activeCategory === 'alumni-success', 'bg-white text-gray-700 hover:bg-gray-50': activeCategory !== 'alumni-success' }"
                            class="px-4 py-2 rounded-full text-sm font-medium border border-gray-300">
                        Alumni Success
                    </button>
                    <button @click="activeCategory = 'events'" 
                            :class="{ 'bg-blue-600 text-white': activeCategory === 'events', 'bg-white text-gray-700 hover:bg-gray-50': activeCategory !== 'events' }"
                            class="px-4 py-2 rounded-full text-sm font-medium border border-gray-300">
                        Events
                    </button>
                    <button @click="activeCategory = 'achievements'" 
                            :class="{ 'bg-blue-600 text-white': activeCategory === 'achievements', 'bg-white text-gray-700 hover:bg-gray-50': activeCategory !== 'achievements' }"
                            class="px-4 py-2 rounded-full text-sm font-medium border border-gray-300">
                        Achievements
                    </button>
                    <button @click="activeCategory = 'announcements'" 
                            :class="{ 'bg-blue-600 text-white': activeCategory === 'announcements', 'bg-white text-gray-700 hover:bg-gray-50': activeCategory !== 'announcements' }"
                            class="px-4 py-2 rounded-full text-sm font-medium border border-gray-300">
                        Announcements
                    </button>
                </div>
            </div>

            @if($news->isEmpty())
                <!-- Empty State -->
                <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-newspaper text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No News Articles Yet</h3>
                    <p class="text-gray-500 mb-6">Be the first to share news with the alumni community.</p>
                    @if(in_array(auth()->user()->role ?? '', ['super_admin', 'department_admin', 'chapter_admin']))
                    <a href="{{ route('news.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-medium">
                        <i class="fas fa-plus mr-2"></i>Create First Article
                    </a>
                    @endif
                </div>
            @else
                <!-- Featured Article (First article) -->
                @php $featured = $news->first(); @endphp
                <article class="bg-white rounded-lg shadow-lg overflow-hidden mb-8" x-show="activeCategory === 'all' || activeCategory === '{{ $featured->category }}'">
                    <div class="relative">
                        <div class="h-64 bg-gradient-to-r from-blue-600 to-purple-600"></div>
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-90 text-gray-900">
                                <i class="fas fa-star mr-1 text-yellow-500"></i> Featured
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $featured->category_color }}">
                                {{ $featured->category_name }}
                            </span>
                            <span class="ml-2 text-sm text-gray-500">{{ $featured->published_at ? $featured->published_at->diffForHumans() : 'Just now' }}</span>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ $featured->title }}</h2>
                        <p class="text-gray-600 mb-4">{{ Str::limit(strip_tags($featured->content), 250) }}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                @if($featured->creator)
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold mr-3">
                                    {{ strtoupper(substr($featured->creator->first_name ?? 'A', 0, 1)) }}{{ strtoupper(substr($featured->creator->last_name ?? '', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $featured->creator->first_name }} {{ $featured->creator->last_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $featured->creator->department->name ?? 'Staff' }}</p>
                                </div>
                                @else
                                <div class="w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center text-white text-sm font-bold mr-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Admin</p>
                                </div>
                                @endif
                            </div>
                            <a href="{{ route('news.show', $featured) }}" class="text-blue-600 hover:text-blue-500 font-medium text-sm">
                                Read More <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- News Articles -->
                <div class="space-y-6">
                    @foreach($news->skip(1) as $article)
                    <article class="bg-white rounded-lg shadow hover:shadow-lg transition-shadow" x-show="activeCategory === 'all' || activeCategory === '{{ $article->category }}'">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $article->category_color }}">
                                    {{ $article->category_name }}
                                </span>
                                <span class="ml-2 text-sm text-gray-500">{{ $article->published_at ? $article->published_at->diffForHumans() : 'Just now' }}</span>
                                @if($article->scope === 'department')
                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">
                                    <i class="fas fa-building mr-1"></i> Department
                                </span>
                                @elseif($article->scope === 'chapter')
                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">
                                    <i class="fas fa-users mr-1"></i> Chapter
                                </span>
                                @endif
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">{{ $article->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit(strip_tags($article->content), 200) }}</p>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-sm text-gray-500">
                                    @if($article->creator)
                                    <div class="w-6 h-6 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 text-xs font-bold mr-2">
                                        {{ strtoupper(substr($article->creator->first_name ?? 'A', 0, 1)) }}
                                    </div>
                                    <span>{{ $article->creator->first_name }} {{ $article->creator->last_name }}</span>
                                    @else
                                    <i class="fas fa-user-circle mr-1"></i>
                                    <span>Admin</span>
                                    @endif
                                </div>
                                <a href="{{ route('news.show', $article) }}" class="text-blue-600 hover:text-blue-500 font-medium text-sm">
                                    Read More <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($news->hasPages())
                <div class="mt-8">
                    {{ $news->links() }}
                </div>
                @endif
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">News Stats</h3>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Total Articles</span>
                        <span class="font-medium">{{ number_format($stats['total'] ?? 0) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">This Month</span>
                        <span class="font-medium">{{ $stats['this_month'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Most Popular</span>
                        <span class="font-medium text-blue-600">{{ $stats['popular_category'] ?? 'None' }}</span>
                    </div>
                </div>
            </div>

            <!-- Recent Articles -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Articles</h3>
                <div class="space-y-4">
                    @forelse($news->take(3) as $recent)
                    <div class="border-l-4 border-blue-500 pl-3">
                        <a href="{{ route('news.show', $recent) }}" class="text-sm text-gray-800 hover:text-blue-600 font-medium line-clamp-2">{{ Str::limit($recent->title, 50) }}</a>
                        <p class="text-xs text-gray-500 mt-1">{{ $recent->published_at ? $recent->published_at->diffForHumans() : 'Just now' }}</p>
                    </div>
                    @empty
                    <p class="text-sm text-gray-500">No recent articles</p>
                    @endforelse
                </div>
            </div>

            <!-- Newsletter Signup -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow p-6 text-white">
                <h3 class="text-lg font-semibold mb-2">Stay Updated</h3>
                <p class="text-blue-100 text-sm mb-4">Get the latest alumni news delivered to your inbox</p>
                <div class="space-y-3">
                    <input type="email" placeholder="Your email address" 
                           class="w-full px-3 py-2 rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white">
                    <button class="w-full bg-white text-blue-600 py-2 rounded-md font-medium hover:bg-gray-100">
                        Subscribe
                    </button>
                </div>
            </div>

            <!-- Popular Tags -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Popular Tags</h3>
                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        #AlumniSuccess
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        #Innovation
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        #Networking
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        #Career
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        #Technology
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
