<x-app-layout>
    <div class="container">
        <h1>All posts</h1>
            @foreach (['success', 'error', 'warning', 'info'] as $msg)
                @if(session($msg))
                    <div class="flash flash-{{ $msg }}">
                        {{ session($msg) }}
                    </div>
                @endif
            @endforeach
        <a href="{{ route('posts.create') }}" class="btn primary">Create post</a>

        <ul class="post-list">
            @foreach($posts as $post)
                <li class="card">
                    <h2>{{ $post->title }}</h2>
                    <p>{{ $post->content }}</p>

                    <div class="actions">
                        <a href="{{ route('posts.show', $post->id) }}" class="btn">Show</a>
                        <a href="{{ route('posts.edit', $post->id) }}" class="btn secondary">Edit</a>

                        <form action="{{ route('posts.destroy', $post->id) }}" method="post">
                            @csrf
                            @method('delete')
                            <input type="submit" value="Delete" class="btn danger">
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>