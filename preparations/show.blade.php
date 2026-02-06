@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Detalles de la Producción #{{ $production->id }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('productions.edit', $production) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('productions.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información Principal</h6>
                <div class="pl-lg-4">
                    
                    <div class="row row-show">
                        {{-- Área/Parcela --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-map-marked-alt"></i> Área/Parcela</label>
                                <p>{{ $production->area->name ?? 'N/A' }}</p>
                                <p class="text-muted small">Finca: {{ $production->area->farm->name ?? 'N/A' }}</p>
                            </div>
                        </div>

                        {{-- Tipo de Cultivo --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-seedling"></i> Tipo de Cultivo Producido</label>
                                <p>{{ $production->cropType->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Detalles de Calidad y Registro</h6>

                    <div class="row row-show">
                        {{-- Fecha de Registro --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-calendar-alt"></i> Fecha de Registro</label>
                                <p>{{ date('d/m/Y', strtotime($production->date_production)) }}</p>
                            </div>
                        </div>

                        {{-- Calidad --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-star-half-alt"></i> Calidad</label>
                                <p><span class="badge badge-pill badge-info">{{ $production->quality }}</span></p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Procesos Asociados</h6>
                    
                    <div class="row row-show">
                        {{-- Cosecha Relacionada --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-box-open"></i> Cosecha ID</label>
                                <p>{{ $production->harvest_id ? '#'.$production->harvest_id : 'Ninguna' }}</p>
                            </div>
                        </div>
                        
                        {{-- Preparación Relacionada --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-hand-rock"></i> Preparación ID</label>
                                <p>{{ $production->preparation_id ? '#'.$production->preparation_id : 'Ninguna' }}</p>
                            </div>
                        </div>
                        
                        {{-- Siembra Relacionada --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-seedling"></i> Siembra ID</label>
                                <p>{{ $production->sowing_id ? '#'.$production->sowing_id : 'Ninguna' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Notas Adicionales</h6>

                    <div class="row row-show">
                        {{-- Descripción --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-file-alt"></i> Descripción / Notas</label>
                                <p class="text-wrap">{{ $production->description ?? 'Sin notas.' }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
@endsection