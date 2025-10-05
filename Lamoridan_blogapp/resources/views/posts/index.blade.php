@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Your Blog Posts</h3>
    <a href="{{ route('posts.create') }}" class="btn btn-primary">+ New Post</a>
</div>

@if($posts->isEmpty())
    <div class="alert alert-info">You haven't created any posts yet.</div>
@else
    <div class="list-group">
        @foreach($posts as $post)
            <a href="{{ route('posts.show', $post->id) }}" class="list-group-item list-group-item-action">
                <h5 class="mb-1">{{ $post->title }}</h5>
                <small>{{ $post->created_at->format('F d, Y') }}</small>
            </a>
        @endforeach
    </div>
@endif
@endsection
