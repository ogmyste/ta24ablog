@extends('partials.layout')

@section('content')
    <main class="mx-auto max-w-3xl px-4 py-8">
        <h1 class="mb-6 text-3xl font-bold">New post</h1>
        @include('admin.posts._form', ['action' => route('admin.posts.store'), 'method' => 'POST', 'post' => null, 'button' => 'Create post'])
    </main>
@endsection
