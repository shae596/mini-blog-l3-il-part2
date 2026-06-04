<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Le Blog')</title>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>
    <div class="dashboard-shell">
        @include('components.dashboard.sidebar')

        <main class="main-content">
            @include('components.dashboard.topbar')

            <div class="content">
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>
