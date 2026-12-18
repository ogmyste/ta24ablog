<form method="POST" action="{{ $action }}" class="card gap-4 border border-base-300 bg-base-100 p-6 shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label class="form-control w-full">
        <span class="label-text mb-2 font-medium">Title</span>
        <input class="input input-bordered w-full @error('title') input-error @enderror" name="title" value="{{ old('title', $post->title ?? '') }}" maxlength="255" required autofocus>
        @error('title') <span class="label-text-alt mt-1 text-error">{{ $message }}</span> @enderror
    </label>

    <label class="form-control w-full">
        <span class="label-text mb-2 font-medium">Body</span>
        <textarea class="textarea textarea-bordered min-h-48 w-full @error('body') textarea-error @enderror" name="body" required>{{ old('body', $post->body ?? '') }}</textarea>
        @error('body') <span class="label-text-alt mt-1 text-error">{{ $message }}</span> @enderror
    </label>

    <div class="flex gap-3">
        <button class="btn btn-primary" type="submit">{{ $button }}</button>
        <a class="btn btn-ghost" href="{{ route('admin.posts.index') }}">Cancel</a>
    </div>
</form>
