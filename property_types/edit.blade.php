@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1">
        <div class="card shadow">
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-edit"></i> Actualizar Tipo de Propiedad: {{ $propertyType->name }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('property-types.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body container-fluid">
                <form action="{{ route('property-types.update', $propertyType) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    @include('property-types.form', ['propertyType' => $propertyType])
                </form>
            </div>
        </div>
    </div>
@endsection