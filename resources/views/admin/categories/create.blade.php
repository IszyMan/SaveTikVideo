@extends('layouts.admin')

@section('title','Create Category')

@section('content')

<div class="page-header">

    <div>

        <h1>Create Category</h1>

        <p class="page-subtitle">

            Organize your blog posts into categories.

        </p>

    </div>

    <a
        href="{{ route('admin.categories.index') }}"
        class="btn-primary"
        style="width:auto">

        ← Back

    </a>

</div>

@if($errors->any())

<div class="alert">

    <ul>

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form
    action="{{ route('admin.categories.store') }}"
    method="POST">

    @csrf

    @include('admin.categories._form')

</form>

@endsection