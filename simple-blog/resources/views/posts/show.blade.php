@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="card mb-4 border-0 shadow-sm">
        @if($post->category->image)
            <img src="{{ $post->category->image }}"
                 alt="{{ $post->category->name }}" class="card-img-top"
                 style="max-height: 280px; object-fit: cover;">
        @endif

        <div class="card-body">
            <h1 class="h3 mb-2">{{ $post->title }}</h1>

            <p class="text-muted small mb-3">
                Category:
                <a href="{{ route('category.show', $post->category->slug) }}" class="text-decoration-none">
                    {{ $post->category->name }}
                </a>
                · by {{ $post->user->name }}
                · {{ optional($post->published_at)->format('d M Y') }}
            </p>

            <div class="mb-4">
                {!! nl2br(e($post->content)) !!}
            </div>

            <a href="{{ route('home') }}" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>

    @if($moreFromCategory->count())
        <h3 class="h5 mb-3">More posts from this category</h3>
        <ul>
            @foreach($moreFromCategory as $item)
                <li>
                    <a href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
