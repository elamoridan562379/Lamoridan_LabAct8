@extends('layouts.app')

@section('content')
<h3>Create New Post</h3>

<form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" class="form-control" name="title" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Content</label>
        <textarea class="form-control" name="content" rows="5" required></textarea>
    </div>

    <button type="submit" class="btn btn-success">Save Post</button>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
