@extends('layouts.admin')

@section('title','Categories')

@section('content')

<div class="card">

    <div class="page-header">

        <div>

            <h1>Categories</h1>

            <p class="page-subtitle">

                Manage blog categories.

            </p>

        </div>

        <a
            href="{{ route('admin.categories.create') }}"
            class="btn-primary"
            style="width:auto">

            + New Category

        </a>

    </div>

    @if(session('success'))

        <div class="alert success">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="alert">

            {{ session('error') }}

        </div>

    @endif

    <form
        method="GET"
        style="margin-bottom:25px;">

        <input
            type="text"
            name="search"
            placeholder="Search category..."
            value="{{ request('search') }}">

    </form>

    <table class="table">

        <thead>

        <tr>

            <th>Name</th>

            <th>Slug</th>

            <th>Posts</th>

            <th>Action</th>

        </tr>

        </thead>

        <tbody>

        @forelse($categories as $category)

            <tr>

                <td>

                    <strong>{{ $category->name }}</strong>

                </td>

                <td>

                    {{ $category->slug }}

                </td>

                <td>

                    {{ $category->posts_count }}

                </td>

                <td>

                    <a
                        href="{{ route('admin.categories.edit',$category) }}">

                        Edit

                    </a>

                    |

                    <form
                        action="{{ route('admin.categories.destroy', $category) }}"
                        method="POST"
                        style="display:inline"
                        onsubmit="return confirm('Delete this category?');">
                
                        @csrf
                        @method('DELETE')
                
                        <button
                            type="submit"
                            class="btn-sm btn-danger">
                            Delete
                        </button>
                
                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="4">

                    No categories found.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

    {{ $categories->links() }}

</div>

@endsection