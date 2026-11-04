
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User Management')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="{{ route('users.index') }}" class="brand">
            User Management
        </a>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Add User
        </a>
    </div>
</header>

<main class="container main-content">

    @include('partials.alerts')

    @yield('content')

</main>

</body>
</html>
