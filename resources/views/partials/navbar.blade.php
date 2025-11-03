<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #3EB489;">
    <div class="container-fluid">
        <!-- Logo à gauche -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('images/nasute_logo.jpg') }}" alt="Logo" width="70" height="40" class="d-inline-block align-text-top me-2">
            {{ config('app.name', 'Laravel') }}
        </a>

        <!-- Toggle mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Collapse -->
        <div class="ms-auto" id="mainNavbar">
            <ul class="navbar-nav ms-auto d-flex align-items-center mb-2 mb-lg-0" style="width:auto;">
                <!-- Dropdown (icône de profil) -->
                <li class="nav-item dropdown">
                    <a class="nav-link text-white d-flex align-items-center" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-2"></i> <!-- fs-2 pour plus grand -->
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Déconnecter</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Eviter que le contenu soit caché sous la navbar fixe -->
<style>
    main { padding-top: 70px; } /* ajuste si ta navbar a une autre hauteur */

    /* Supprimer flèche du dropdown */
    .dropdown-toggle::after {
        display: none;
    }
</style>
