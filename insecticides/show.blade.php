@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Detalles del Insecticida: {{ $insecticide->name }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('insecticides.edit', $insecticide) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('insecticides.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información Principal</h6>
                <div class="pl-lg-4">
                    
                    <div class="row row-show">
                        {{-- Nombre Comercial --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-barcode"></i> Nombre Comercial</label>
                                <p class="h4">{{ $insecticide->name }}</p>
                            </div>
                        </div>

                        {{-- Ingrediente Activo --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-flask"></i> Ingrediente Activo</label>
                                <p>{{ $insecticide->active_ingredient }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row row-show">
                        {{-- Tipo de Insecticida --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-tag"></i> Tipo</label>
                                <p><span class="badge badge-pill badge-success">{{ $insecticide->type_insecticide ?? 'N/A' }}</span></p>
                            </div>
                        </div>
                        
                        {{-- Cultivo Recomendado --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-leaf"></i> Cultivo Recomendado</label>
                                <p>{{ $insecticide->crop->name ?? 'Múltiples/Genérico' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Dosis Recomendada</h6>

                    <div class="row row-show">
                        {{-- Dosis Recomendada --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-vial"></i> Dosis</label>
                                <p class="h4">{{ number_format($insecticide->recomended_dose, 2) ?? 'N/A' }}</p>
                            </div>
                        </div>

                        {{-- Unidad de Medida --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-balance-scale"></i> Unidad de Medida</label>
                                <p class="h4">{{ $insecticide->measure ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Documentación</h6>

                    <div class="row row-show">
                        {{-- Ficha Técnica --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-link"></i> Ficha Técnica (URL)</label>
                                @if ($insecticide->technical_sheel)
                                    <p><a href="{{ $insecticide->technical_sheel }}" target="_blank" class="text-primary">{{ $insecticide->technical_sheel }}</a></p>
                                @else
                                    <p>No se proporcionó enlace a la ficha técnica.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
@endsection