@extends('template.main') 

@section('title', 'Restablecer Vínculo')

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
                <i class="fas fa-hammer me-2"></i> {{ __('Forjar Nuevo Juramento') }}
            </div>

            <div class="card-body p-5">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    
                    <div class="row mb-3">
                        <label for="email" class="col-md-4 col-form-label text-md-end" style="color: #AAAAAA;">
                            {{ __('Correo del Alma') }}
                        </label>

                        <div class="col-md-6">
                            <input id="email" type="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus
                                style="
                                    background-color: #333333; 
                                    border-color: #555555; 
                                    color: #FFFFFF;
                                "
                            >

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    
                    <div class="row mb-3">
                        <label for="password" class="col-md-4 col-form-label text-md-end" style="color: #AAAAAA;">
                            {{ __('Nueva Contraseña') }}
                        </label>

                        <div class="col-md-6">
                            <input id="password" type="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                name="password" required autocomplete="new-password"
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

                    
                    <div class="row mb-3">
                        <label for="password-confirm" class="col-md-4 col-form-label text-md-end" style="color: #AAAAAA;">
                            {{ __('Confirmar Nueva Contraseña') }}
                        </label>

                        <div class="col-md-6">
                            <input id="password-confirm" type="password" 
                                class="form-control" 
                                name="password_confirmation" required autocomplete="new-password"
                                style="
                                    background-color: #333333; 
                                    border-color: #555555; 
                                    color: #FFFFFF;
                                "
                            >
                        </div>
                    </div>

                    <div class="row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="submit" class="btn ds-btn-outline">
                                {{ __('Restablecer Vínculo') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection