@extends('layouts.app')

@section('title', 'Home')

@push('styles')
<style>
.hero-featured {
    background: radial-gradient(circle at top left, #0f172a 0, #020617 50%, #000 100%);
    color: #f9fafb;
    border-radius: 1.5rem;
    overflow: hidden;
}
.hero-featured .hero-content {
    padding: 2.5rem 2rem;
}
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .25rem .8rem;
    border-radius: 999px;
    background: rgba(15, 118, 110, 0.18);
    color: #5eead4;
    font-size: .8rem;
    text-transform: uppercase;
    letter-spacing: .07em;
}
.hero-title {
    font-size: clamp(1.8rem, 3vw, 2.4rem);
}
.hero-meta {
    font-size: .9rem;
    color: #e5e7eb;
}

.category-slider {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    padding-bottom: .5rem;
    scroll-snap-type: x mandatory;
}
.category-slider::-webkit-scrollbar {
    height: 6px;
}
.category-slider::-webkit-scrollbar-thumb {
    background: #cbd5f5;
    border-radius: 999px;
}
.category-card {
    min-width: 220px;
    max-width: 260px;
    scroll-snap-align: start;
    border-radius: 1rem;
    overflow: hidden;
    border: 0;
    box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
    transition: transform .18s ease, box-shadow .18s ease;
}
.category-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 32px rgba(15, 23, 42, .18);
}
.category-card img {
    height: 120px;
    object-fit: cover;
}
.category-pill {
    font-size: .8rem;
    padding: .1rem .5rem;
    border-radius: 999px;
    background-color: #eff6ff;
    color: #1d4ed8;
}
.post-card {
    border-radius: 1rem;
    border: 0;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08);
}
.post-card:hover {
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
}
</style>
@endpush

@section('content')
    {{-- Featured blog hero --}}
    @if($featured)
        <section class="hero-featured mb-5">
            <div class="row g-0 align-items-stretch">
                <div class="col-md-7 hero-content">
                    <div class="hero-badge mb-3">
                        <span style="width:8px;height:8px;border-radius:999px;background:#5eead4;"></span>
                        Featured article
                    </div>

                    <h1 class="hero-title mb-3">
                        {{ $featured->title }}
                    </h1>

                    <p class="hero-meta mb-2">
                        In
                        <a href="{{ route('category.show', $featured->category->slug) }}" class="text-decoration-none text-cyan-300">
                            {{ $featured->category->name }}
                        </a>
                        · {{ optional($featured->published_at)->format('d M Y') }}
                        · by {{ $featured->user->name }}
                    </p>

                    <p class="mb-4 text-gray-100">
                        {{ \Illuminate\Support\Str::limit(strip_tags($featured->content), 220) }}
                    </p>

                    <a href="{{ route('blog.show', $featured->slug) }}" class="btn btn-primary btn-lg">
                        Read Featured Post
                    </a>
                </div>

                <div class="col-md-5 d-none d-md-block">
                    @if($featured->category->image)
                        <img src="{{ $featured->category->image }}"
                             alt="{{ $featured->category->name }}"
                             class="w-100 h-100"
                             style="object-fit: cover;">
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Categories slider --}}
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Browse by Category</h2>
            <span class="text-muted small">Click a card to see posts in that category</span>
        </div>

        @if($categories->count())
            <div class="category-slider">
                @foreach($categories as $category)
                    <a href="{{ route('category.show', $category->slug) }}" class="text-decoration-none text-dark">
                        <div class="card category-card">
                            @if($category->image)
                                <img src="{{ $category->image }}" alt="{{ $category->name }}">
                            @endif
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h5 class="card-title mb-0">{{ $category->name }}</h5>
                                    <span class="category-pill">
                                        {{ $category->posts_count }} {{ \Illuminate\Support\Str::plural('post', $category->posts_count) }}
                                    </span>
                                </div>
                                @if($category->description)
                                    <p class="card-text small text-muted mb-0">
                                        {{ \Illuminate\Support\Str::limit($category->description, 70) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-muted">No categories yet.</p>
        @endif
    </section>

    {{-- Recent posts --}}
    <section id="recent-posts">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Recent Posts</h2>
            <span class="text-muted small">Latest from all categories</span>
        </div>

        @if($recentPosts->count())
            <div class="row g-3">
                @foreach($recentPosts as $post)
                    <div class="col-md-6 col-lg-4">
                        <div class="card post-card h-100">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-2">
                                    <a href="{{ route('blog.show', $post->slug) }}"
                                       class="text-decoration-none text-dark">
                                        {{ $post->title }}
                                    </a>
                                </h5>
                                <p class="small text-muted mb-2">
                                    <a href="{{ route('category.show', $post->category->slug) }}"
                                       class="text-decoration-none">
                                        {{ $post->category->name }}
                                    </a>
                                    · {{ optional($post->published_at)->format('d M Y') }}
                                </p>
                                <p class="card-text small mb-3">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                                </p>
                                <div class="mt-auto">
                                    <a href="{{ route('blog.show', $post->slug) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">No posts yet.</p>
        @endif
    </section>
@endsection
