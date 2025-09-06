<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistema de gestión de tickets para software">
    <meta name="author" content="OpenHands">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sistema de Tickets para Software - {{ config('app.name', 'Laravel') }}</title>

    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎫</text></svg>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Custom CSS -->
    <link href="{{ secure_asset('css/custom.css') }}" rel="stylesheet">

    <!-- Estilos adicionales -->
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3bc9db;
            --success-color: #38b000;
            --warning-color: #ff9e00;
            --danger-color: #ef476f;
            --dark-color: #212529;
            --light-color: #f8f9fa;
            --gray-color: #6c757d;
            --border-radius: 0.5rem;
            --box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            --nav-height: 72px;
            --footer-height: 64px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.2rem 1rem;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.25rem;
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark-color) !important;
            transition: all 0.2s;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 700;
            color: var(--dark-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-success {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-group .btn {
            margin-right: 2px;
        }

        .table {
            color: var(--dark-color);
        }

        .table thead th {
            background-color: #f8f9fc;
            border-bottom: 2px solid #e3e6f0;
            font-weight: 600;
        }

        .badge {
            font-weight: 600;
            padding: 0.35em 0.65em;
        }

        .comment-box {
            background-color: #f8f9fc;
            border-radius: 0.35rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .comment-user {
            font-weight: 600;
            color: var(--primary-color);
        }

        .comment-date {
            color: #858796;
            font-size: 0.85rem;
        }

        .ticket-status {
            display: inline-block;
            padding: 0.25em 0.6em;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 0.35rem;
        }

        .status-open {
            background-color: #4e73df;
            color: white;
        }

        .status-in-progress {
            background-color: #f6c23e;
            color: white;
        }

        .status-resolved {
            background-color: #1cc88a;
            color: white;
        }

        .status-closed {
            background-color: #858796;
            color: white;
        }

        .form-control:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .dropdown-item:hover {
            background-color: #f8f9fc;
            color: var(--primary-color);
        }

        .alert {
            border-radius: 0.35rem;
            border: none;
        }

        .alert-success {
            background-color: #e6f8f1;
            color: #1cc88a;
        }

        .alert-danger {
            background-color: #f8e6e6;
            color: #e74a3b;
        }

        .pagination {
            margin-top: 1rem;
        }

        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .page-link {
            color: var(--primary-color);
        }

        .page-link:hover {
            color: var(--primary-color);
        }

        .ticket-image {
            max-width: 100%;
            height: auto;
            border-radius: 0.35rem;
            margin-top: 0.5rem;
        }

        .media-preview {
            max-width: 150px;
            max-height: 150px;
            margin-right: 10px;
            margin-bottom: 10px;
            border-radius: 0.35rem;
            border: 1px solid #e3e6f0;
        }

        .preview-container {
            display: flex;
            flex-wrap: wrap;
            margin-top: 10px;
        }
    </style>

    @yield('styles')
</head>

<body>
    <div id="app" class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-md navbar-light shadow-sm sticky-top">
            <div class="container-fluid px-0">
                <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                    <div class="home-icon-wrapper me-2">
                        <svg viewBox="0 0 24 24" width="32" height="32">
                            <path fill="#dddee1" d="M0 6a6 6 0 0 1 6-6h12a6 6 0 0 1 6 6v12a6 6 0 0 1-6 6H6a6 6 0 0 1-6-6z"></path>
                            <path fill="var(--icon-color, #101214)" d="M5.875 10.688v7.437h4.375V13.75h3.5v4.375h4.375v-7.437L12 5z"></path>
                        </svg>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                        <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('tickets.index') }}">
                                    <i class="fas fa-ticket-alt me-1"></i> {{ __('Tickets') }}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('tickets.create') }}">
                                    <i class="fas fa-plus-circle me-1"></i> {{ __('Nuevo Ticket') }}
                                </a>
                            </li>
                            @can('ver usuarios')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('users.index') }}">
                                    <i class="fas fa-users me-1"></i> {{ __('Usuarios') }}
                                </a>
                            </li>
                            @endcan
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> {{ __('Iniciar sesión') }}
                            </a>
                        </li>
                        @endif

                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i> {{ __('Registrarse') }}
                            </a>
                        </li>
                        @endif
                        @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown"
                                class="nav-link home-icon-wrapper-user p-0"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                                v-pre>
                                <span class="initials-circle">
                                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}{{ strtoupper(substr(strrchr(Auth::user()->name,' '),1,1) ?? '') }}
                                </span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <h6 class="dropdown-header">
                                    <i class="fas fa-user me-1"></i> Perfil de Usuario
                                </h6>
                                <div class="dropdown-divider"></div>

                                @can('ver usuarios')
                                <a class="dropdown-item" href="{{ route('users.show', Auth::id()) }}">
                                    <i class="fas fa-id-card me-1"></i> {{ __('Mi Perfil') }}
                                </a>
                                @endcan

                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-1"></i> {{ __('Cerrar sesión') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="d-flex flex-column flex-fill align-items-start {{ Request::is('login') || Request::is('register') ? '' : 'py-4' }}">
            @if (Request::is('login') || Request::is('register'))
            @yield('content')
            @else
            <div class="container-fluid px-0 w-100">
                <div class="row g-0 w-100">
                    <div class="col-12 px-0">
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
            </div>
            @endif
        </main>

        <footer class="bg-white py-4 mt-auto">
            <div class="container">
                <div class="text-center">
                    <p class="text-muted mb-0">© {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.</p>
                </div>
            </div>
        </footer>
    </div>

    <style>
        .home-icon-wrapper {
            width: 26px;
            height: 26px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 8px;
            background-color: #DDDEE1;
            transition: outline 0.4s, box-shadow 0.4s;
            outline: 6px solid transparent;
        }

        .navbar-brand:hover .home-icon-wrapper {
            outline-color: #F0F1F2;
            cursor: pointer;
            box-shadow: 0 0 0 2px #DDDEE1;
        }

        .home-icon-wrapper-user {
            width: 26px;
            height: 26px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background-color: #00875A;
            transition: outline 0.4s, box-shadow 0.4s;
            border: 2px solid transparent;
            padding: 0;
        }

        .home-icon-wrapper-user:hover {
            outline-color: #F0F1F2;
            cursor: pointer;
            box-shadow: 0 0 0 6px #F0F1F2;
        }

        .initials-circle {
            font-size: 12px;
            color: #FFFFFF;
            line-height: 1;
            user-select: none;
        }
    </style>

    <script>
        // Desactivar confirmaciones del navegador para formularios
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.setAttribute('onsubmit', 'return true;');
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
