@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>{{ $post->title }}</h1>
        <p>{{ $post->content }}</p>
        <a href="{{ route('posts.list') }}" class="btn btn-secondary">Back to Posts</a>
    </div>
@endsection