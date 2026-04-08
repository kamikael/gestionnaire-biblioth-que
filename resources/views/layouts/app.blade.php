<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bibliotheque')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body {
            background: #f4f7fb;
        }

        .app-shell {
            min-height: 100vh;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .hero-card,
        .stat-card,
        .content-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.08);
        }

        .hero-card {
            background: linear-gradient(135deg, #ffffff, #eef4ff);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
            <div class="container py-2">
                <a class="navbar-brand" href="{{ route('accueil') }}">Bibliotheque</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('accueil') ? 'active fw-semibold' : '' }}" href="{{ route('accueil') }}">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('livres.*') ? 'active fw-semibold' : '' }}" href="{{ route('livres.index') }}">Livres</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('auteurs.*') ? 'active fw-semibold' : '' }}" href="{{ route('auteurs.index') }}">Auteurs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-semibold' : '' }}" href="{{ route('categories.index') }}">Categories</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('emprunts.*') ? 'active fw-semibold' : '' }}" href="{{ route('emprunts.index') }}">Emprunts</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="container py-5">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
