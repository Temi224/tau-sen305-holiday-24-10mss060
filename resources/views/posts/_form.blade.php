<form class="editor-form" method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="field">
        <label for="title">Title</label>
        <input id="title" name="title" type="text" maxlength="255" value="{{ old('title', $post?->title) }}" required>
        @error('title')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="category_id">Topic</label>
        <select id="category_id" name="category_id" required>
            <option value="">Choose a topic</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $post?->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="body">Your story</label>
        <textarea id="body" name="body" rows="16" minlength="10" required>{{ old('body', $post?->body) }}</textarea>
        @error('body')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="draft" @selected(old('status', $post?->status ?? 'draft') === 'draft')>Save as draft</option>
            <option value="published" @selected(old('status', $post?->status ?? 'draft') === 'published')>Publish now</option>
        </select>
        @error('status')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="form-actions">
        <button class="button" type="submit">Save post</button>
        <a class="text-link" href="{{ route('posts.mine') }}">Cancel</a>
    </div>
</form>
