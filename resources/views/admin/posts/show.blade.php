<!-- resources/views/admin/posts/show.blade.php -->
@extends('layouts.admin')

@section('title', $post->title)

@section('content')
<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">{{ $post->title }}</h2>
        <div class="flex space-x-2">
            <a href="{{ route('admin.posts.edit', $post) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition">
                Edit
            </a>
            <a href="{{ route('admin.posts.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                Back to Posts
            </a>
        </div>
    </div>

    <div class="p-6">
        <div class="mb-4">
            <span class="text-sm font-medium text-gray-700">Status:</span>
            @if($post->is_published)
                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                    Published
                </span>
            @else
                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                    Draft
                </span>
            @endif
        </div>

        <div class="mb-4">
            <span class="text-sm font-medium text-gray-700">Published At:</span>
            <span class="ml-2 text-sm text-gray-600">
                {{ $post->published_at ? $post->published_at->format('F j, Y g:i A') : 'Not published' }}
            </span>
        </div>

        @if($post->featured_image)
            <div class="mb-6">
                <img src="{{ asset('storage/' . $post->featured_image) }}"
                     alt="{{ $post->title }}"
                     class="w-full max-w-2xl h-64 object-cover rounded-lg border border-gray-200">
            </div>
        @endif

        @if($post->excerpt)
            <div class="mb-6">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Excerpt:</h3>
                <p class="text-gray-600 italic bg-gray-50 p-4 rounded-lg">{{ $post->excerpt }}</p>
            </div>
        @endif

        <div>
            <h3 class="text-sm font-medium text-gray-700 mb-3">Content:</h3>
            <div class="prose max-w-none text-gray-800 leading-relaxed">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>
    </div>
</div>
@endsection
