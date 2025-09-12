{{-- @extends('layouts.app')

@section('title', $post->title)

@section('content')
<article>
    <header style="margin-bottom: 2rem; text-align: center;">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: #2c3e50;">{{ $post->title }}</h1>
        <p style="color: #7f8c8d; font-size: 1.1rem;">
            Published on {{ $post->published_at->format('F j, Y') }}
        </p>
    </header>

    @if($post->featured_image)
        <div style="margin-bottom: 2rem; text-align: center;">
            <img src="{{ asset('storage/' . $post->featured_image) }}"
                 alt="{{ $post->title }}"
                 style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div style="font-size: 1.1rem; line-height: 1.8; color: #34495e;">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>
    </div>

    <div style="margin-top: 2rem; text-align: center;">
        <a href="{{ route('posts.index') }}" class="btn">← Back to All Posts</a>
    </div>
</article>
@endsection --}}
