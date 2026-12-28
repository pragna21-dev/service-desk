<!DOCTYPE html>
<html>

<head>
    <title>@yield('title', 'Service Desk')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <header>
        <h1>Service Desk</h1>
    </header>

    <nav>
        <a href="{{ route('tickets.index') }}"
            class="{{ request()->routeIs('tickets.index') ? 'active' : '' }}">
            Tickets
        </a>

        &nbsp;&nbsp;&nbsp;

        <a href="{{ route('tickets.create') }}"
            class="{{ request()->routeIs('tickets.create') ? 'active' : '' }}">
            Create Ticket
        </a>
    </nav>

    <main>
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        @yield('content')
    </main>

    <footer>
        <p>Copyright 2026 Service Desk</p>
    </footer>

</body>

</html>