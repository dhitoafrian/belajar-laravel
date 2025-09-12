{{-- @extends('layouts.app')

@section('title', 'Blog Posts')

@section('content')
<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem; color: #2c3e50;">Blog Posts</h1>
    <p style="color: #7f8c8d; font-size: 1.1rem;">Discover the latest articles and insights</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
    @forelse($posts as $post)
        <article class="card" style="transition: transform 0.3s; cursor: pointer;" onclick="window.location.href='{{ route('posts.show', $post->slug) }}'">
            @if($post->featured_image)
                <div style="height: 200px; overflow: hidden;">
                    <img src="{{ asset('storage/' . $post->featured_image) }}"
                         alt="{{ $post->title }}"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            @endif

            <div class="card-body">
                <h2 style="margin-bottom: 0.5rem; color: #2c3e50;">
                    <a href="{{ route('posts.show', $post->slug) }}"
                       style="text-decoration: none; color: inherit;">
                        {{ $post->title }}
                    </a>
                </h2>

                <p style="color: #7f8c8d; margin-bottom: 1rem; font-size: 0.9rem;">
                    {{ $post->published_at->format('F j, Y') }}
                </p>

                <p style="margin-bottom: 1rem; line-height: 1.6;">
                    {{ $post->excerpt }}
                </p>

                <a href="{{ route('posts.show', $post->slug) }}" class="btn">Read More</a>
            </div>
        </article>
    @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
            <h3 style="color: #7f8c8d;">No posts available yet</h3>
            <p style="color: #95a5a6;">Check back later for new content!</p>
        </div>
    @endforelse
</div>

@if($posts->hasPages())
    <div style="margin-top: 3rem;">
        {{ $posts->links() }}
    </div>
@endif

<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
</style>
@endsection --}}


