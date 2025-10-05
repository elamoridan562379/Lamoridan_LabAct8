@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3>{{ $post->title }}</h3>
        <p class="text-muted">Posted on {{ $post->created_at->format('F d, Y') }}</p>
        <hr>
        <p>{{ $post->content }}</p>

        <hr>
        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>

        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">Delete</button>
        </form>

        <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>
</div>
@endsection
