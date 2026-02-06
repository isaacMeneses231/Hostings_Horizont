@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1">
        <div class="card shadow">
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-plus-circle"></i> Registrar Siembra/Cultivo</h3>
                    </div>
                    <div class="col-4 text-right">
                        {{-- Botón para volver al índice del recurso --}}
                        <a href="{{ route('sowings.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body container-fluid">
                {{-- No incluimos enctype a menos que sepas que se va a subir un archivo --}}
                <form action="{{ route('sowings.store') }}" method="POST">
                    @csrf
                    {{-- Incluimos el formulario parcial --}}
                    @include('sowings.form')
                </form>
            </div>
        </div>
    </div>
@endsection