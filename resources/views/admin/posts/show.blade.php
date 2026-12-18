@extends('partials.layout')

@section('content')
    <main class="mx-auto max-w-3xl px-4 py-8">
        <article class="card gap-4 border border-base-300 bg-base-100 p-6 shadow-sm">
            <h1 class="text-3xl font-bold">{{ $post->title }}</h1>
            <p class="text-sm text-base-content/70">Created {{ $post->created_at->format('M j, Y') }}</p>
            <div class="whitespace-pre-line leading-7">{{ $post->body }}</div>
            <div class="flex gap-3">
                <a class="btn btn-primary" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                <a class="btn btn-ghost" href="{{ route('admin.posts.index') }}">Back to posts</a>
            </div>
        </article>
    </main>
@endsection
