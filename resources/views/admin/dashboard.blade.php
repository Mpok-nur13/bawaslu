@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang kembali, ' . Auth::user()->name . '!')

@section('content')
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <div class="bg-white border-l-4 border-blue-500 rounded-lg shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase">Total Users</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $stats['total_users'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('users.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-semibold">
                    Lihat semua →
                </a>
            </div>
        </div>

        <!-- Total Posts -->
        <div class="bg-white border-l-4 border-green-500 rounded-lg shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase">Total Posts</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $stats['total_posts'] }}</p>
                    <p class="text-xs text-gray-600 mt-1 font-medium">{{ $stats['published_posts'] }} published</p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('posts.index') }}" class="text-sm text-green-600 hover:text-green-800 font-semibold">
                    Lihat semua →
                </a>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="bg-white border-l-4 border-purple-500 rounded-lg shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase">Categories</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $stats['total_categories'] }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('categories.index') }}" class="text-sm text-purple-600 hover:text-purple-800 font-semibold">
                    Lihat semua →
                </a>
            </div>
        </div>

        <!-- Total Documents -->
        <div class="bg-white border-l-4 border-red-500 rounded-lg shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold uppercase">Documents</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $stats['total_regulation_documents'] }}</p>
                    <p class="text-xs text-gray-600 mt-1 font-medium">{{ $stats['anggota_users'] }} anggota</p>
                </div>
                <div class="bg-red-100 rounded-full p-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('regulation-documents.index') }}" class="text-sm text-red-600 hover:text-red-800 font-semibold">
                    Lihat semua →
                </a>
            </div>
        </div>
    </div>

    <!-- Charts & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Posts by Status Chart -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Posts by Status</h3>
            <div style="height: 250px;">
                <canvas id="postsStatusChart" 
                        data-chart-data='{{ json_encode($postsByStatus) }}'></canvas>
            </div>
        </div>

        <!-- Posts Trend Chart -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Posts Trend (Last 7 Days)</h3>
            <div style="height: 250px;">
                <canvas id="postsTrendChart" 
                        data-chart-data='{{ json_encode(['labels' => $postsTrendLabels, 'values' => $postsTrend]) }}'></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

        <!-- Top Contributors -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Top Contributors</h3>
            <div class="space-y-3">
                @forelse($topAuthors as $author)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold shadow">
                                {{ strtoupper(substr($author->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $author->name }}</p>
                                <p class="text-xs text-gray-600">{{ $author->posts_count + $author->regulation_documents_count }} uploads</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">{{ $author->posts_count + $author->regulation_documents_count }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-600 text-center py-4">Belum ada data</p>
                @endforelse
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('posts.create') }}" class="flex items-center justify-center w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-semibold transition shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New Post
                </a>
                <a href="{{ route('users.create') }}" class="flex items-center justify-center w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New User
                </a>
                <a href="{{ route('banners.create') }}" class="flex items-center justify-center w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-semibold transition shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New Banner
                </a>
                <a href="{{ route('categories.create') }}" class="flex items-center justify-center w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg font-semibold transition shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New Category
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Posts & Users -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Posts -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-4 pb-3 border-b-2 border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">Recent Posts</h3>
                <a href="{{ route('posts.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-semibold">View All →</a>
            </div>
            <div class="space-y-3">
                @forelse($recentPosts as $post)
                    <div class="p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900 hover:text-blue-600 transition">
                                    <a href="{{ route('posts.show', $post) }}">{{ Str::limit($post->title, 50) }}</a>
                                </h4>
                                <p class="text-xs text-gray-600 mt-1 font-medium">
                                    By {{ $post->author->name }} • {{ $post->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <span class="ml-2 px-3 py-1 text-xs font-bold rounded-full {{ $post->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-600 text-center py-8">Belum ada postingan</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-4 pb-3 border-b-2 border-gray-200">
                <h3 class="text-lg font-bold text-gray-900">Recent Users</h3>
                <a href="{{ route('users.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-semibold">View All →</a>
            </div>
            <div class="space-y-3">
                @forelse($recentUsers as $user)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold shadow">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-600">{{ $user->email }}</p>
                            </div>
                        </div>
                        <span class="text-xs text-gray-600 font-medium">{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-600 text-center py-8">Belum ada user</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
