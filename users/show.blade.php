@extends('layouts.panel')
{{-- Si tu plantilla usa @section('title') puedes descomentar la siguiente línea: --}}
{{-- @section('title', 'User/Show') --}}

@section('content')
    {{-- Estructura de Tarjeta Principal y Contenedor de Perfil --}}
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            {{-- Encabezado de la Tarjeta --}}
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Perfil de Usuario: {{ $user->name }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        {{-- Botones de acción --}}
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar Perfil
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información del Perfil</h6>
                <div class="pl-lg-4">
                    
                    {{-- Imagen de Perfil --}}
                    <div class="row row-show">
                        <div class="col-lg-12 text-center mb-4">
                            <label class="form-control-label" for="profileImage"><i class="fas fa-image"></i> Imagen de Perfil</label>
                            <div class="mb-3">
                                <img src="{{ $user->image() }}" alt="Profile Image" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">
                            </div>
                        </div>
                    </div>

                    {{-- Nombre --}}
                    <div class="row row-show">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for="name"><i class="fas fa-user-circle"></i> Nombre Completo</label>
                                <p>{{ $user->name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Email --}}
                    <div class="row row-show">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for="email"><i class="fas fa-envelope-square"></i> Correo Electrónico</label>
                                <p>{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- ID y Fecha de Registro --}}
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-id-card"></i> ID de Usuario</label>
                                <p><span class="badge badge-pill badge-primary">{{ $user->id }}</span></p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-calendar-check"></i> Miembro Desde</label>
                                <p>{{ $user->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            {{-- Footer de la Tarjeta (Mantiene los botones de fácil acceso si es necesario) --}}
            <div class="card-footer bg-white border-0 text-right">
                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-info btn-mostrar">
                    <i class="fas fa-edit"></i> Editar Perfil
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-secondary btn-mostrar">
                    <i class="fas fa-arrow-left"></i> Volver al Listado
                </a>
            </div>
            
        </div>
    </div>
@endsection