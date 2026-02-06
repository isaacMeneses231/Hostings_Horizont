@extends('layouts.panel')
{{-- Si tu plantilla usa @section('title') puedes descomentar la siguiente línea: --}}
{{-- @section('title', 'User/Create') --}}

@section('content')
    <div class="col-xl-12 order-xl-1">
        <div class="card shadow">
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-plus-circle"></i> Registrar Usuario</h3>
                    </div>
                    <div class="col-4 text-right">
                        {{-- La ruta debe apuntar al índice de usuarios --}}
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body container-fluid">
                {{-- Es crucial agregar 'enctype="multipart/form-data"' para que la imagen de perfil se suba correctamente --}}
                <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- Usamos 'users.form' asumiendo que ya renombraste el archivo --}}
                    @include('users.form')
                </form>
            </div>
        </div>
    </div>
@endsection