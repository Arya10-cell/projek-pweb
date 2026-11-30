<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Klinik') - Sistem Antrean Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @php
        $role = auth()->check() ? strtolower(auth()->user()->role) : null;
    @endphp

    <nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard.index') }}">Sistem Antrean Klinik</a>

            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a>

                @if ($role === 'admin')
                    <a class="nav-link" href="{{ route('poli.index') }}">Poli</a>
                @endif

                @if (in_array($role, ['admin', 'dokter']))
                    <a class="nav-link" href="{{ route('antrean.index') }}">Antrean</a>
                @endif
            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-3 mb-0">
                    @csrf
                    <span class="navbar-text text-white small">{{ auth()->user()->nama }} ({{ ucfirst($role) }})</span>
                    <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>