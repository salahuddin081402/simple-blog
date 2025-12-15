@extends('layouts.app')

@section('title', $category->name)

@push('styles')
<style>
.category-hero {
    border-radius: 1.5rem;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
}
.category-hero img {
    max-height: 260px;
    object-fit: cover;
}
</style>
@endpush

@section('content')
    <section class="category-hero mb-4 bg-white">
        <div class="row g-0 align-items-stretch">
            <div class="col-md-5">
                @if($category->image)
                    <img src="{{ $category->image }}"
                         alt="{{ $category->name }}" class="w-100 h-100">
                @endif
            </div>
            <div class="col-md-7 p-4">
                <h1 class="h3 mb-2">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="text-muted mb-3">{{ $category->description }}</p>
                @endif
                <p class="small text-muted mb-0">
                    {{ $posts->count() }} {{ \Illuminate\Support\Str::plural('post', $posts->count()) }}
                    in this category.
                </p>
            </div>
        </div>
    </section>

    @forelse($posts as $post)
        <div class="card mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h3 class="h5 mb-2">
                    <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">
                        {{ $post->title }}
                    </a>
                </h3>
                <p class="small text-muted mb-2">
                    {{ optional($post->published_at)->format('d M Y') }}
                    · by {{ $post->user->name ?? 'Admin' }}
                </p>
                <p class="mb-3">
                    {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 150) }}
                </p>
                <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-outline-primary">
                    Read More
                </a>
            </div>
        </div>
    @empty
        <p>No posts in this category yet.</p>
    @endforelse
@endsection
