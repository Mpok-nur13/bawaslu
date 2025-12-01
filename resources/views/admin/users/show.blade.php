@extends('layouts.admin')

@section('title', 'User Detail')
@section('page-title', 'User Detail')
@section('page-subtitle', 'Informasi lengkap user')

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
            <div class="space-x-2">
                <a href="{{ route('users.edit', $user) }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                    Edit User
                </a>
                <a href="{{ route('users.index') }}" class="bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-medium">
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- User Info Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="text-center mb-6">
                    <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-red-600 to-red-800 flex items-center justify-center text-white font-bold text-4xl mb-4">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                    <p class="text-gray-600">{{ $user->email }}</p>
                    @if ($user->id === auth()->id())
                        <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                            Current User
                        </span>
                    @endif
                </div>

                <div class="space-y-4">
                    <div class="border-t pt-4">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Account Information</h3>
                        <dl class="space-y-2">
                            <div>
                                <dt class="text-xs text-gray-500">Email Verified</dt>
                                <dd class="text-sm font-medium text-gray-900">
                                    @if ($user->email_verified_at)
                                        <span class="text-green-600">✓ Verified</span>
                                        <p class="text-xs text-gray-500">{{ $user->email_verified_at->format('d M Y') }}</p>
                                    @else
                                        <span class="text-gray-500">Not verified</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500">Joined Date</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $user->created_at->format('d M Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-gray-500">Last Updated</dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $user->updated_at->format('d M Y') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="border-t pt-4">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Statistics</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-blue-50 rounded-lg p-3 text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ $postsCount }}</div>
                                <div class="text-xs text-gray-600">Posts</div>
                            </div>
                            <div class="bg-green-50 rounded-lg p-3 text-center">
                                <div class="text-2xl font-bold text-green-600">{{ $user->created_at->diffInDays(now()) }}</div>
                                <div class="text-xs text-gray-600">Days Active</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Posts -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Recent Posts</h3>
                
                @if ($user->posts->count() > 0)
                    <div class="space-y-4">
                        @foreach ($user->posts->take(10) as $post)
                            <div class="border-b pb-4 last:border-b-0">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-800 hover:text-red-600">
                                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                        </h4>
                                        <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $post->excerpt }}</p>
                                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                            <span>{{ $post->created_at->format('d M Y') }}</span>
                                            <span class="px-2 py-1 rounded-full {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ ucfirst($post->status) }}
                                            </span>
                                            @if ($post->is_featured)
                                                <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">Featured</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if ($post->featured_image)
                                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-20 h-20 object-cover rounded ml-4">
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($user->posts->count() > 10)
                        <div class="mt-4 text-center">
                            <a href="{{ route('posts.index') }}?user={{ $user->id }}" class="text-red-600 hover:text-red-700 font-medium text-sm">
                                View All Posts ({{ $user->posts->count() }}) →
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-600">User belum membuat postingan</p>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            @if ($user->id !== auth()->id())
                <div class="mt-6 bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Actions</h3>
                    <div class="space-y-3">
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="delete-form" data-message="User ini akan dihapus permanen! Semua postingan user akan tetap ada.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium">
                                Delete User
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
