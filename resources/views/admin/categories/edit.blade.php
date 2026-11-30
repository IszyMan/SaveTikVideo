@extends('layouts.admin')

@section('title','Edit Category')

@section('content')

<div class="page-header">

    <div>

        <h1>Edit Category</h1>
        <p>Edit your blog category.</p>

    </div>

    <a
        href="{{ route('admin.categories.index') }}"
        class="btn-primary">

        ← Back

    </a>

</div>

<form
    action="{{ route('admin.categories.update',$category) }}"
    method="POST">

    @csrf
    @method('PUT')

    @include('admin.categories._form')

</form>

@endsection