@extends('layouts.panel')
{{-- Si tu plantilla usa @section('title') puedes descomentar la siguiente línea: --}}
{{-- @section('title', 'User/Update') --}}

@section('content')
    <div class="col-xl-12 order-xl-1">
        <div class="card shadow">
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        {{-- Muestra el nombre del usuario que se está editando --}}
                        <h3 class="mb-0"><i class="fas fa-edit"></i> Actualizar Usuario: {{ $user->name }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        {{-- Botón para volver al listado --}}
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body container-fluid">
                {{-- Es crucial agregar 'enctype="multipart/form-data"' para la subida de archivos --}}
                <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    {{-- Usamos 'users.form' con la variable $user --}}
                    @include('users.form', ['user' => $user])
                </form>
            </div>
        </div>
    </div>
@endsection