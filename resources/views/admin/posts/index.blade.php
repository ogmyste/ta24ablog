@extends('partials.layout')

@section('content')
    <main class="mx-auto max-w-5xl px-4 py-8">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h1 class="text-3xl font-bold">Posts</h1>
            <a class="btn btn-primary" href="{{ route('admin.posts.create') }}">New post</a>
        </div>

        <div class="overflow-x-auto rounded-box border border-base-300 bg-base-100">
            <table class="table">
                <thead><tr><th>ID</th><th>Title</th><th>Created</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->created_at->format('M j, Y') }}</td>
                            <td>
                                <div class="join">
                                    <a class="join-item btn btn-sm btn-info" href="{{ route('admin.posts.show', $post) }}">View</a>
                                    <a class="join-item btn btn-sm btn-warning" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="join-item btn btn-sm btn-error" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center">No posts yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $posts->links() }}</div>
    </main>
@endsection
