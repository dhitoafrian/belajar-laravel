<!-- resources/views/partials/tab-posts.blade.php -->
<div class="tab-content" id="posts" style="display: none;">
    <h2>Latest Posts</h2>

    @if($posts->count() > 0)
        <div class="posts-container">
            @foreach($posts as $post)
                <div class="post-card">
                    @if($post->image)
                        <div class="post-image">
                            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}">
                        </div>
                    @endif
                    <div class="post-content">
                        <h3 class="post-title">{{ $post->title }}</h3>
                        <div class="post-text">{!! nl2br(e($post->content)) !!}</div>
                        <div class="post-date">{{ $post->created_at->format('d M Y') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-posts">
            <p>Belum ada posts tersedia.</p>
        </div>
    @endif
</div>
