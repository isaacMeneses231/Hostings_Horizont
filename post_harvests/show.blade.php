@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Detalles del Proceso Post-Cosecha #{{ $postHarvest->id }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('post-harvests.edit', $postHarvest) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('post-harvests.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información de la Actividad</h6>
                <div class="pl-lg-4">
                    
                    <div class="row row-show">
                        {{-- Cosecha Asociada --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-box-open"></i> Cosecha Asociada</label>
                                <p>#{{ $postHarvest->harvest_id }}</p>
                                <p class="text-muted small">Cultivo: {{ $postHarvest->harvest->crop->name ?? 'N/A' }}</p>
                            </div>
                        </div>

                        {{-- Tipo de Proceso --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-tools"></i> Tipo de Proceso</label>
                                <p class="h4"><span class="badge badge-pill badge-warning">{{ $postHarvest->activity_type }}</span></p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Resultados y Costos</h6>

                    <div class="row row-show">
                        {{-- Cantidad Resultante --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-weight-hanging"></i> Cantidad Resultante</label>
                                <p>{{ number_format($postHarvest->quantity_output, 2) }} {{ $postHarvest->unit }}</p>
                            </div>
                        </div>

                        {{-- Pérdida/Desperdicio --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-trash-alt"></i> Pérdida/Desperdicio</label>
                                <p class="text-danger">{{ number_format($postHarvest->quantity_loss ?? 0, 2) }} {{ $postHarvest->unit }}</p>
                            </div>
                        </div>
                        
                        {{-- Costo Total --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-dollar-sign"></i> Costo del Proceso</label>
                                <p class="h4 text-danger">${{ number_format($postHarvest->cost ?? 0, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Ubicación y Tiempo</h6>
                    
                    <div class="row row-show">
                        {{-- Ubicación de Almacenamiento --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-warehouse"></i> Almacenamiento</label>
                                <p>{{ $postHarvest->storage_location ?? 'No especificado' }}</p>
                            </div>
                        </div>
                        
                        {{-- Fecha de Actividad --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-calendar-alt"></i> Fecha de Actividad</label>
                                <p>{{ date('d/m/Y', strtotime($postHarvest->activity_date)) }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Notas Adicionales</h6>

                    <div class="row row-show">
                        {{-- Notas --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-file-alt"></i> Notas Adicionales</label>
                                <p class="text-wrap">{{ $postHarvest->notes ?? 'Sin notas.' }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
@endsection