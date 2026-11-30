@extends('layouts.admin')

@section('title', 'Posts')

@section('content')

<div class="card">

    <div class="page-header">

        <h1>Posts</h1>

        <a href="{{ route('admin.posts.create') }}" class="btn-primary">
            + New Post
        </a>

    </div>

    <table class="table">

        <thead>

        <tr>

            <th>Title</th>

            <th>Category</th>

            <th>Status</th>

            <th>Views</th>

            <th>Published</th>

            <th>Action</th>

        </tr>

        </thead>

        <tbody>

        @forelse($posts as $post)

            <tr>

                <td>{{ $post->title }}</td>

                <td>{{ $post->category?->name }}</td>

                <td>{{ ucfirst($post->status) }}</td>

                <td>{{ number_format($post->views) }}</td>

                <td>{{ optional($post->published_at)->format('d M Y') }}</td>

                <td>

                    <a href="{{ route('admin.posts.edit',$post) }}">
                        Edit
                    </a>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6">

                    No posts found.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

    {{ $posts->links() }}

</div>

@endsection