@extends('layouts.app')

@section('content')
<div class="login-page">
    <div class="login-wrapper">
        <!-- Panel izquierdo -->
        <div class="login-left">
            <h2>Hello!</h2>
            <h3>Have a<br><strong>GOOD DAY</strong></h3>
        </div>

        <!-- Panel derecho -->
        <div class="login-right">
            <div class="login-form">
                <div class="col-md-12 col-lg-12 fade-in">
                    <div class="text-center">
                        <i class="fas fa-ticket-alt fa-4x text-primary mb-3"></i>
                        <h1 class="fw-bold">Sistema de Tickets</h1>
                        <p class="text-muted">Gestión de incidencias de software</p>
                    </div>

                    <div class="login-card">
                        <div class="login-header">
                            <h4 class="mb-0">Iniciar Sesión</h4>
                        </div>

                        <div class="login-body">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-floating mb-4">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nombre@ejemplo.com">
                                    <label for="email">Correo Electrónico</label>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-floating mb-4">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Contraseña">
                                    <label for="password">Contraseña</label>
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        Recordar sesión
                                    </label>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-sign-in-alt me-2"></i>Ingresar
                                    </button>
                                </div>

                                @if (Route::has('password.request'))
                                <div class="text-center mt-4">
                                    <a class="text-decoration-none" href="{{ route('password.request') }}">
                                        ¿Olvidaste tu contraseña?
                                    </a>
                                </div>
                                @endif
                                <p class="text-center mt-3">
                                    ¿No tienes cuenta? <a href="{{ route('register') }}">Crear una cuenta</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .login-page {
        width: 100%;
        min-height: calc(100vh - var(--nav-height) - var(--footer-height));
        display: flex;
        flex-direction: column;
        margin: 0;
        padding: 0;
    }

    .login-wrapper {
        display: flex;
        flex: 1;
        width: 100%;
        margin: 0;
    }

    .login-header {
        padding: 1rem;
        border-bottom: 1px solid #e3e6f0;
        text-align: center;
    }

    .login-left {
        flex: 1;
        background: #0d1b66;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 2rem;
    }

    .login-right {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        padding: 2rem;
    }

    .login-form {
        width: 100%;
        max-width: 400px;
        margin: auto 0;
    }

    .form-control {
        border-radius: 8px;
        padding: 0.75rem;
    }

    .btn-login {
        background: #0d1b66;
        color: #fff;
        padding: 0.75rem;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
    }

    .btn-login:hover {
        background: #0a154d;
    }

    /* 🔹 Responsive */
    @media (max-width: 768px) {
        .login-left {
            display: none !important;
            position: absolute !important;
            visibility: hidden !important;
        }

        .login-wrapper {
            flex-direction: column;
            height: 100%;
            align-items: center;
        }

        .login-right {
            flex: 1;
            height: 100%;
            width: 100%;
            padding: 1.5rem;
        }

        .login-form {
            max-width: 100%;
        }
    }

    @media (max-height: 700px),
    (max-width: 768px) {
        .login-page {
            min-height: calc(100vh - var(--nav-height) - var(--footer-height));
        }

        .login-wrapper {
            flex-direction: column;
            align-items: center;
        }

        .login-left {
            display: none !important;
        }

        .login-right {
            width: 100%;
            padding: 1.5rem;
        }
    }
</style>
@endsection
