@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Detalles del Tipo de Propiedad: {{ $propertyType->name }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('property-types.edit', $propertyType) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('property-types.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información General</h6>
                <div class="pl-lg-4">
                    
                    <div class="row row-show">
                        {{-- Nombre --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-tags"></i> Nombre</label>
                                <p class="h4">{{ $propertyType->name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row row-show">
                        {{-- Descripción --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-file-alt"></i> Descripción</label>
                                <p class="text-wrap">{{ $propertyType->description ?? 'Sin descripción.' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Tiempos de Registro</h6>
                    
                    <div class="row row-show">
                        {{-- Creado en --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-calendar-check"></i> Registro Creado</label>
                                <p>{{ $propertyType->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        
                        {{-- Actualizado en --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-sync"></i> Última Actualización</label>
                                <p>{{ $propertyType->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
@endsection