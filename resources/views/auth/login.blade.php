<x-guest-layout>
    <div class="auth-header">
        <h1><i class="fas fa-gas-pump"></i> VitácoraAGBO</h1>
        <p>Sistema de Control de Combustible y Mantenimiento</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i>
            <strong>Errores:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label"><i class="fas fa-envelope"></i> Correo Electrónico</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" 
                   type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                   placeholder="tu@email.com">
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label"><i class="fas fa-lock"></i> Contraseña</label>
            <input id="password" class="form-control @error('password') is-invalid @enderror" 
                   type="password" name="password" required autocomplete="current-password" 
                   placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
            <label class="form-check-label" for="remember_me">
                <small>Recuérdame en este navegador</small>
            </label>
        </div>

        <button type="submit" class="btn btn-login">
            <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
        </button>

        <div class="auth-links">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">
                    <i class="fas fa-key"></i> ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>
    </form>

    <hr>
    <!--div class="auth-links">
        <small class="text-muted">Credenciales de prueba:</small><br>
        <small class="text-muted">Email: <strong>admin@vitacora.com</strong></small><br>
        <small class="text-muted">Contraseña: <strong>admin123</strong></small>
    </div-->
</x-guest-layout>
