<x-app-layout>
    <div class="container">
        <div class="card">
            <h1 style="font-size: 28px; margin-bottom: 12px;">{{ $post->title }}</h1>
            <p style="font-size: 16px; line-height: 1.6; color: #4b5563;">{{ $post->content }}</p>

            <div class="actions">
                <a href="{{ route('posts.index') }}" class="btn secondary">← Back to All Posts</a>
            </div>
        </div>
    </div>
</x-app-layout> 