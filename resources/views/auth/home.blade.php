@extends('template.main')

@section('title', 'Santuario del Enlace')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            @if (auth()->check())

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success mb-4" role="alert" style="background-color: #4CAF5033; border-color: #4CAF50; color: #C8E6C9;">
                        <i class="fas fa-paper-plane me-2"></i> {{ __('Un nuevo vínculo de verificación ha sido enviado al correo electrónico que proporcionaste.') }}
                    </div>
                @endif

                @if (session('status') && session('status') != 'verification-link-sent')
                    <div class="alert alert-success mb-4" role="alert" style="background-color: #4CAF5033; border-color: #4CAF50; color: #C8E6C9;">
                        {{ session('status') }}
                    </div>
                @endif

                
                
                @if (auth()->user()->hasVerifiedEmail()) 
                    
                    
                    
                    <div class="card mb-4" style="background-color: #1a1a1a; border: 2px solid #4CAF50; color: #FFFFFF; box-shadow: 0 0 10px rgba(76, 175, 80, 0.5);">
                        <div class="card-body text-center">
                            <h5 class="card-title" style="color: #4CAF50;"><i class="fas fa-check-circle me-2"></i> {{ __('Vínculo Consolidado') }}</h5>
                            <p class="card-text" style="color: #CCCCCC;">{{ __('Tu alma está enlazada y tu juramento ha sido verificado.') }}</p>
                        </div>
                    </div>
                @else
                    
                    
                    
                    <div class="card mb-4" style="background-color: #1a1a1a; border: 2px solid var(--ds-highlight-gold); color: #FFFFFF; box-shadow: 0 0 10px rgba(255, 204, 0, 0.5);">
                        <div class="card-body text-center">
                            <h5 class="card-title" style="color: var(--ds-highlight-gold);"><i class="fas fa-exclamation-triangle me-2"></i> {{ __('Vínculo Pendiente') }}</h5>
                            
                            <p class="card-text mb-3" style="color: #CCCCCC;">
                                {{ __('Tu alma debe ser verificada para acceder a las profundidades del Santuario.') }} 
                                <strong class="text-warning">
                                    {{ __('Por favor, revisa tu correo electrónico para el mensaje de confirmación y haz clic en el vínculo.') }}
                                </strong>
                            </p>
                            
                            
                            <form method="POST" action="{{ route('verification.resend') }}"> 
                                @csrf
                                <button type="submit" class="btn ds-btn-outline mb-3" style="background-color: transparent; color: var(--ds-highlight-gold); border-color: var(--ds-highlight-gold);">
                                    <i class="fas fa-paper-plane me-1"></i> {{ __('Re-enviar Vínculo de Verificación') }}
                                </button>
                            </form>

                            <hr style="border-top: 1px solid #444; margin: 1rem 0;">

                            
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary" style="color: #999; border-color: #555;">
                                    <i class="fas fa-door-open me-1"></i> {{ __('Salir del Santuario (Logout)') }}
                                </button>
                            </form>

                        </div>
                    </div>
                @endif

                
                <div class="card mb-4" style="background-color: #1a1a1a; border: 2px solid var(--ds-highlight-gold); box-shadow: 0 0 15px rgba(255, 204, 0, 0.4); color: #FFFFFF;">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #333333; color: var(--ds-highlight-gold); font-size: 1.5rem; border-bottom: 2px solid var(--ds-highlight-gold); padding: 1rem;">
                        <div><i class="fas fa-user-circle me-2"></i> {{ __('Datos del Alma Enlazada') }}</div>
                        
                        @if (auth()->user()->hasVerifiedEmail())
                            <a href="{{ route('home.edit') }}" class="btn ds-btn-outline" style="font-size: 0.8rem; padding: 0.3rem 0.8rem; background-color: transparent; color: var(--ds-highlight-gold); border-color: var(--ds-highlight-gold);">
                                <i class="fas fa-edit me-1"></i> {{ __('Editar Pacto') }}
                            </a>
                        @else
                            <button class="btn ds-btn-outline" disabled style="font-size: 0.8rem; padding: 0.3rem 0.8rem; background-color: transparent; color: #555; border-color: #555;" title="Verifica tu alma para editar">
                                <i class="fas fa-lock me-1"></i> {{ __('Editar Pacto') }}
                            </button>
                        @endif
                    </div>
                    <div class="card-body p-4">
                        <ul class="list-group list-group-flush" style="background-color: transparent;">
                            <li class="list-group-item" style="background-color: transparent; border-color: #444;">
                                <strong>{{ __('Nombre:') }}</strong> <span style="color: white;">{{ Auth::user()->name }}</span>
                            </li>
                            <li class="list-group-item" style="background-color: transparent; border-color: #444;">
                                <strong>{{ __('Correo (Alma):') }}</strong> <span style="color: white;">{{ Auth::user()->email }}</span>
                            </li>
                            <li class="list-group-item" style="background-color: transparent; border-color: #444;">
99  <strong>{{ __('Fecha de Juramento:') }}</strong> <span style="color: white;">{{ Auth::user()->created_at->format('d/m/Y') }}</span>                            </li>
                        </ul>
                    </div>
                </div>

                
                
                
                
                <div class="card" style="
                    background-color: #1a1a1a; 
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
                        <i class="fas fa-fire me-2"></i> {{ __('Hoguera del Santuario: El Descanso del No Muerto') }}
                    </div>

                    <div class="card-body p-5" style="color: #CCCCCC;">
                        <div class="row">
                            
                            
                            <div class="col-md-6 mb-4">
                                <h4 style="color: var(--ds-highlight-gold); border-bottom: 1px dashed #555; padding-bottom: 0.5rem;">
                                    <i class="fas fa-map-marked-alt me-2"></i> {{ __('Estadísticas del Viaje') }}
                                </h4>
                                <p>{{ __('Has accedido al Santuario del Enlace. Estás a salvo por ahora. El camino aún es largo...') }}</p>
                                
                                <ul class="list-group list-group-flush" style="background-color: transparent;">
                                    <li class="list-group-item" style="background-color: #222; border-color: #444; color: #E0E0E0; display: flex; justify-content: space-between;">
                                        <span>{{ __('Almas Acumuladas :') }}</span>
                                        <span style="color: var(--ds-highlight-gold); font-weight: bold;">999</span>
                                    </li>
                                    <li class="list-group-item" style="background-color: #222; border-color: #444; color: #E0E0E0; display: flex; justify-content: space-between;">
                                        <span>{{ __('Nivel de Pacto :') }}</span>
                                        <span style="color: #FFC107; font-weight: bold;">3</span>
                                    </li>
                                    <li class="list-group-item" style="background-color: #222; border-color: #444; color: #E0E0E0; display: flex; justify-content: space-between;">
                                        <span>{{ __('Días en el Santuario:') }}</span>
                                        <span style="color: #FFFFFF; font-weight: bold;">{{ Auth::user()->created_at->diffForHumans(null, true) }}</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="col-md-6 mb-4 d-flex align-items-center justify-content-center">
                                <img src="https://via.placeholder.com/300x200?text=Hoguera+Santuario" alt="Hoguera" class="img-fluid rounded" style="opacity: 0.8;">
                            </div>
                        </div>
                        
                        <hr style="border-top: 1px solid #444; margin: 2rem 0;">
                        
                        <p class="text-center mt-4" style="font-style: italic; color: #888;">
                            {{ __('No te olvides de encender la hoguera y descansar un rato. El camino de los No Muertos es arduo.') }}
                        </p>
                    </div>
                </div>

            
            
            
            @else
                <div class="alert alert-danger text-center p-4" role="alert" style="background-color: #d32f2f33; color: #d32f2f; border-color: #d32f2f; border: 1px solid;">
                    <h3 class="text-danger mb-3"><i class="fas fa-skull-crossbones me-2"></i> {{ __('Alma Desconocida') }}</h3>
                    <p class="lead mb-4">{{ __('No puedes entrar al Santuario sin enlazar tu Alma. Por favor, inicia sesión para continuar tu juramento.') }}</p>
                    
                    <a href="{{ route('login') }}" class="btn ds-btn px-5" style="background-color: var(--ds-highlight-gold); color: black; font-weight: bold; border-color: var(--ds-highlight-gold);">
                        <i class="fas fa-sign-in-alt me-2"></i> {{ __('Iniciar Sesión') }}
                    </a>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection