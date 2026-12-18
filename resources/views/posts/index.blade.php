@extends('partials.layout')

@section('content')
    <main class="mx-auto max-w-5xl px-4 py-8">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h1 class="text-3xl font-bold">Posts</h1>
            <a class="btn btn-primary" href="{{ route('admin.posts.create') }}">Create post</a>
        </div>

        @if (session('status'))
            <div class="alert alert-success mb-4" role="status">{{ session('status') }}</div>
        @endif

        <div class="overflow-x-auto rounded-box border border-base-300 bg-base-100">
            <table class="table">
                <thead><tr><th>Title</th><th>Updated</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td><a class="link link-hover font-semibold" href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></td>
                            <td>{{ $post->updated_at->format('M j, Y') }}</td>
                            <td class="flex gap-2">
                                <a class="btn btn-sm btn-outline" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-error btn-outline" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-8 text-center">No posts yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $posts->links() }}</div>
    </main>
@endsection
