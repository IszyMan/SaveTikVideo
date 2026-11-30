@extends('layouts.admin')

@section('title', 'Edit Post')

@section('content')
    <div class="page-header">
        <h1>Edit {{ $post->title }}</h1>
    </div>

    @include('admin.posts.form')
@endsection