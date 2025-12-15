@extends('layouts.app')

@section('title', 'Manage Posts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Posts</h1>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Add Post</a>
</div>

<table class="table table-hover align-middle">
    <thead>
    <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Status</th>
        <th>Published At</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    @foreach($posts as $post)
        <tr>
            <td>{{ $post->title }}</td>
            <td>{{ $post->category->name ?? '-' }}</td>
            <td>{{ ucfirst($post->status) }}</td>
            <td>{{ optional($post->published_at)->format('d M Y H:i') }}</td>
            <td>
                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')" type="submit">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $posts->links() }}
@endsection
