<!-- resources/views/admin/posts/create.blade.php -->
@extends('layouts.admin')

@section('content')
    <div class="mx-2 flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Create New Post</h1>
        <a href="{{ route('admin.posts.index') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white -mt-8 px-4 py-2 rounded-lg transition">
            Back to Posts
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-lg">
        <div class="p-6">
            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                    <input type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror"
                        id="title" name="title" value="{{ old('title') }}" required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Content *</label>
                    <textarea
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('content') border-red-500 @enderror"
                        id="content" name="content" rows="6" required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                    <input type="file"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('image') border-red-500 @enderror"
                        id="image" name="image" accept="image/*">
                    @error('image')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                            id="is_published" name="is_published" value="1"
                            {{ old('is_published', true) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">Publish immediately</span>
                    </label>
                </div>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                    Create Post
                </button>
            </form>
        </div>
    </div>
@endsection
