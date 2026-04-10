<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>CreaTicket — @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <header class="site-header">
        <div class="header-inner">
            <img src="{{ asset('img/Logo.png') }}" alt="CreaTicket logo" class="logo">
            <h1>@yield('page-title')</h1>
        </div>

        @yield('header-center')

        <nav class="header-right">
            @yield('header-actions')
        </nav>
    </header>

    <main class="dashboard-content">
        @yield('content')
    </main>

    @yield('scripts')

</body>
</html>