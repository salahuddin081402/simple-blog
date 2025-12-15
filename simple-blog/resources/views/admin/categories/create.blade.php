@extends('layouts.app')

@section('title', 'Create Category')

@section('content')
<h1 class="h4 mb-3">Create Category</h1>

<form action="{{ route('admin.categories.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description (optional)</label>
        <textarea name="description"
                  class="form-control @error('description') is-invalid @enderror"
                  rows="3">{{ old('description') }}</textarea>
        @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Image URL (required for nice UI)</label>
        <input type="text" name="image"
               class="form-control @error('image') is-invalid @enderror"
               value="{{ old('image') }}"
               placeholder="https://…">
        @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">
            Paste any valid external image URL (e.g. from Pexels/Unsplash).
        </div>
    </div>

    <button class="btn btn-primary" type="submit">Save Category</button>
</form>
@endsection
