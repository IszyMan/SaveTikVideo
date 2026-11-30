@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<h1 class="page-title">

    Dashboard

</h1>

<p class="page-subtitle">

    Welcome back,
    {{ auth()->user()->name }}

</p>

<div class="stats-grid">

    <div class="stat-card">

        <span>Total Posts</span>

        <h2>

            {{ $posts }}

        </h2>

    </div>

    <div class="stat-card">

        <span>Categories</span>

        <h2>

            {{ $categories }}

        </h2>

    </div>

    <div class="stat-card">

        <span>Comments</span>

        <h2>

            {{ $comments }}

        </h2>

    </div>

    <div class="stat-card">

        <span>Users</span>

        <h2>

            {{ $users }}

        </h2>

    </div>

</div>

<div class="dashboard-grid">

    <div class="card">

        <div class="card-header">

            Latest Posts

        </div>

        @if($latestPosts->count())

            <table class="dashboard-table">

                <thead>

                    <tr>

                        <th>Title</th>

                        <th>Status</th>

                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($latestPosts as $post)

                    <tr>

                        <td>

                            {{ $post->title }}

                        </td>

                        <td>

                            {{ ucfirst($post->status) }}

                        </td>

                        <td>

                            {{ optional($post->created_at)->format('d M Y') }}

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        @else

            <div class="empty-state">

                No blog posts yet.

            </div>

        @endif

    </div>

    <div class="card">

        <div class="card-header">

            Quick Actions

        </div>

        <div class="quick-actions">

            <a href="{{ route('admin.posts.create') }}" class="action-btn">

                + New Post

            </a>

            <a href="{{ route('admin.categories.create') }}" class="action-btn">

                + New Category

            </a>

        </div>

    </div>

</div>

@endsection