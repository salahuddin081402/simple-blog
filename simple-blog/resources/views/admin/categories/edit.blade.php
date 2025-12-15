@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<h1 class="h4 mb-3">Edit Category</h1>

<form action="{{ route('admin.categories.update', $category) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $category->name) }}">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description (optional)</label>
        <textarea name="description"
                  class="form-control @error('description') is-invalid @enderror"
                  rows="3">{{ old('description', $category->description) }}</textarea>
        @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Image URL</label>
        <input type="text" name="image"
               class="form-control @error('image') is-invalid @enderror"
               value="{{ old('image', $category->image) }}">
        @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if($category->image)
            <div class="mt-2">
                <img src="{{ $category->image }}" alt=""
                     style="width:120px;height:70px;object-fit:cover;">
            </div>
        @endif
    </div>

    <button class="btn btn-primary" type="submit">Update Category</button>
</form>
@endsection
