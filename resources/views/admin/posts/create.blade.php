@extends('layouts.admin')

@section('title', 'Create Post')

@section('content')
    <div class="page-header">
        <h1>Create New Post</h1>
    </div>

    @include('admin.posts.form', ['post' => null])
@endsection