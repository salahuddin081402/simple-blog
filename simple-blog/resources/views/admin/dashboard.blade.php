@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="h3 mb-4">Admin Dashboard</h1>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-bg-primary mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Categories</h5>
                <p class="display-6 mb-0">{{ $totalCategories }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-success mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Posts</h5>
                <p class="display-6 mb-0">{{ $totalPosts }}</p>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('admin.categories.index') }}" class="btn btn-primary me-2">Manage Categories</a>
<a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Manage Posts</a>
@endsection
