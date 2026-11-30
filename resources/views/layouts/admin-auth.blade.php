<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin Login')
    </title>

    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">

</head>

<body class="auth-body">

    <main class="auth-container">

        @yield('content')

    </main>

</body>

</html>