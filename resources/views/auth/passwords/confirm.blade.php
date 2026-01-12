@extends('template.main') 

@section('title', 'Confirmar Juramento')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-lg-8 col-md-10">

        
        <div class="card" style="
            background-color: #1a1a1a; /* Fondo oscuro */
            border: 2px solid var(--ds-highlight-gold);
            box-shadow: 0 0 15px rgba(255, 204, 0, 0.4);
            color: #FFFFFF;
        ">
            <div class="card-header" style="
                background-color: #333333;
                color: var(--ds-highlight-gold);
                font-size: 1.8rem;
                border-bottom: 2px solid var(--ds-highlight-gold);
                text-align: center;
                padding: 1rem;
            ">
                <i class="fas fa-key me-2"></i> {{ __('Reafirmar Juramento') }}
            </div>

            <div class="card-body p-5">
                <p class="mb-4" style="color: #CCCCCC;">
                    {{ __('Por favor, confirma tu contraseña (Juramento) antes de continuar hacia las zonas protegidas.') }}
                </p>

                <form method="POST" action="{{ route('password.confirm') }}">
                    @csrf

                    <div class="row mb-3">
                        <label for="password" class="col-md-4 col-form-label text-md-end" style="color: #AAAAAA;">
                            {{ __('Contraseña (Juramento)') }}
                        </label>

                        <div class="col-md-6">
                            <input id="password" type="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                name="password" required autocomplete="current-password"
                                style="
                                    background-color: #333333; 
                                    border-color: #555555; 
                                    color: #FFFFFF;
                                "
                            >

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-0">
                        <div class="col-md-8 offset-md-4">
                            <button type="submit" class="btn ds-btn-outline">
                                {{ __('Confirmar Juramento') }}
                            </button>

                            @if (Route::has('password.request'))
                                <a class="btn btn-link" href="{{ route('password.request') }}" style="color: #FFC107;">
                                    {{ __('¿Olvidaste tu Juramento?') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection