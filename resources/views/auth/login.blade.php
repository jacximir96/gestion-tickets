@extends('layouts.app')

@section('content')
<div class="login-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 fade-in">
                <div class="text-center mb-5">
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
                        </form>
                    </div>
                    
                    <div class="login-footer">
                        <p class="mb-0">
                            &copy; {{ date('Y') }} Sistema de Gestión de Tickets de Software
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Estilos específicos para la página de login */
    .login-page {
        flex: 1; /* Ocupa el espacio disponible sin forzar el alto */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem 0;
    }

    .login-card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }
    
    .login-header {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-bottom: 1px solid #e3e6f0;
        text-align: center;
    }
    
    .login-body {
        padding: 2rem;
    }
    
    .login-footer {
        background-color: #f8f9fa;
        padding: 1rem;
        border-top: 1px solid #e3e6f0;
        text-align: center;
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .fade-in {
        animation: fadeIn 0.8s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection
