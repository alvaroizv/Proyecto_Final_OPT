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
                <i class="fas fa-fire-extinguisher me-2"></i> {{ __('Avivar la Flama Olvidada') }}
            </div>

            <div class="card-body p-5">
                @if (session('status'))
                    
                    <div class="alert alert-success mb-4" role="alert" style="background-color: #4CAF5033; border-color: #4CAF50; color: #C8E6C9;">
                        {{ session('status') }}
                    </div>
                @endif

                <p class="mb-4" style="color: #CCCCCC;">
                    {{ __('Ingresa el correo electrónico del Alma Enlazada para restaurar el Vínculo.') }}
                </p>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="row mb-3">
                        <label for="email" class="col-md-4 col-form-label text-md-end" style="color: #AAAAAA;">
                            {{ __('Correo del Alma') }}
                        </label>

                        <div class="col-md-6">
                            <input id="email" type="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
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

                    <div class="row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="submit" class="btn ds-btn-outline">
                                {{ __('Enviar Vínculo de Restauración') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection