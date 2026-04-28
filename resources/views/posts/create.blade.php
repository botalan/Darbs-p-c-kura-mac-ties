<x-app-layout>
            <h1>Create Post</h1>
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
            <form class="form" action="{{ route('posts.store') }}" method="post">
                @csrf

                <label for="title">Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    class="input @error('title') error @enderror"
                    value="{{ old('title') }}"
                >
                @error('title')
                    <div class="error-text">{{ $message }}</div>
                @enderror

                <label for="content">Content</label>
                <textarea
                    id="content"
                    name="content"
                    class="input @error('content') error @enderror"
                >{{ old('content') }}</textarea>
                @error('content')
                    <div class="error-text">{{ $message }}</div>
                @enderror

                <div class="actions">
                    <button type="submit" class="btn primary">Create</button>
                    <a href="{{ route('posts.index') }}" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>