@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Detalles de la Siembra #{{ $sowing->id }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('sowings.edit', $sowing) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar Siembra
                        </a>
                        <a href="{{ route('sowings.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información General</h6>
                <div class="pl-lg-4">
                    
                    <div class="row row-show">
                        {{-- Cultivo Asociado --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-seedling"></i> Cultivo Asociado</label>
                                <p>{{ $sowing->crop->name ?? 'N/A' }}</p>
                                <p class="text-muted small">Área: {{ $sowing->crop->area_name->name ?? 'N/A' }}</p>
                            </div>
                        </div>

                        {{-- Fecha de Siembra --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-calendar-alt"></i> Fecha de Siembra</label>
                                <p>{{ date('d/m/Y', strtotime($sowing->sowing_date)) }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Detalles de Semilla y Área</h6>

                    <div class="row row-show">
                        {{-- Tipo/Variedad de Semilla --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-leaf"></i> Tipo/Variedad de Semilla</label>
                                <p>{{ $sowing->crap_type }}</p>
                            </div>
                        </div>

                        {{-- Cantidad de Semilla Usada --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-weight-hanging"></i> Cantidad de Semilla (Kg/L)</label>
                                <p>{{ $sowing->seed_amount }}</p>
                            </div>
                        </div>

                        {{-- Área Sembrada --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-globe-americas"></i> Área Sembrada</label>
                                <p>{{ $sowing->area_sown }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Estado y Tiempos</h6>
                    
                    <div class="row row-show">
                        {{-- Estado --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-info-circle"></i> Estado Actual</label>
                                {{-- Usamos un badge para que se vea más profesional --}}
                                <p><span class="badge badge-pill badge-info">{{ $sowing->status }}</span></p>
                            </div>
                        </div>

                        {{-- Creado en --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-calendar-check"></i> Registro Creado</label>
                                <p>{{ $sowing->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        
                        {{-- Actualizado en --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-sync"></i> Última Actualización</label>
                                <p>{{ $sowing->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
@endsection