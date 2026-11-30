<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin Dashboard')
    </title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

</head>

<body>

<div class="admin-wrapper">

    <aside class="sidebar">

        <div class="logo">

            <a href="{{ route('admin.dashboard') }}">
                SaveTikVideo
            </a>

        </div>

        <ul class="menu">

            <li>
                <a href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.posts.index') }}">
                    Posts
                </a>
            </li>

            <li>
                <a href="{{ route('admin.categories.index') }}">
                    Categories
                </a>
            </li>

            <li>
                <a href="#">
                    Tags
                </a>
            </li>

            <li>
                <a href="#">
                    Comments
                </a>
            </li>

            <li>
                <a href="#">
                    Users
                </a>
            </li>

        </ul>

    </aside>

    <main class="content">

        <header class="topbar">

            <div>

                Welcome,
                {{ auth()->user()->name }}

            </div>

            <form
                action="{{ route('admin.logout') }}"
                method="POST">

                @csrf

                <button>

                    Logout

                </button>

            </form>

        </header>

        <section class="page-content">

            @yield('content')

        </section>

    </main>

</div>

@stack('scripts')

</body>

</html>