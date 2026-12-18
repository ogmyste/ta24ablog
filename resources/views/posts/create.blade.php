@extends('partials.layout')

@section('content')
    <main class="mx-auto max-w-3xl px-4 py-8">
        <h1 class="mb-6 text-3xl font-bold">Create post</h1>
        @include('posts.partials.form', ['action' => route('admin.posts.store'), 'method' => 'POST', 'post' => null, 'button' => 'Publish post'])
    </main>
@endsection
