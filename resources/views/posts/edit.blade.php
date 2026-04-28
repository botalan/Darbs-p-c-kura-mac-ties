<x-app-layout>
    <div class="container">
        <div class="card">
            <h1>Edit Post</h1>
            {{-- Error block --}}
            @if ($errors->any())
                <div class="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="form" action="{{ route('posts.update', $post->id) }}" method="post">
                @csrf
                @method('put')

                <label for="title">Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="input @error('title') error @enderror"
                    value="{{ old('title', $post->title) }}"
                >
                @error('title')
                    <div class="error-text">{{ $message }}</div>
                @enderror

                <label for="content">Content</label>
                <textarea
                    id="content"
                    name="content"
                    class="input @error('content') error @enderror"
                >{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <div class="error-text">{{ $message }}</div>
                @enderror

                <div class="actions">
                    <button type="submit" class="btn primary">Update</button>
                    <a href="{{ route('posts.index') }}" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>