@extends('partials.layout')

@section('content')
    <main class="mx-auto max-w-3xl px-4 py-8">
        @if (session('status'))
            <div class="alert alert-success mb-4" role="status">{{ session('status') }}</div>
        @endif

        <article class="card gap-4 border border-base-300 bg-base-100 p-6 shadow-sm">
            <h1 class="text-3xl font-bold">{{ $post->title }}</h1>
            <p class="text-sm text-base-content/70">Updated {{ $post->updated_at->format('M j, Y') }}</p>
            <div class="whitespace-pre-line leading-7">{{ $post->body }}</div>
            <div class="flex gap-3">
                @can('update', $post)
                    <a class="btn btn-primary" href="{{ route('admin.posts.edit', $post) }}">Edit post</a>
                @endcan
                <a class="btn btn-ghost" href="{{ route('home') }}">Back to blog</a>
            </div>
        </article>
    </main>
@endsection
