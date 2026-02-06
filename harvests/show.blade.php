@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Detalles de la Cosecha #{{ $harvest->id }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('harvests.edit', $harvest) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('harvests.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información Principal</h6>
                <div class="pl-lg-4">
                    
                    <div class="row row-show">
                        {{-- Cultivo Cosechado --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-leaf"></i> Cultivo Asociado</label>
                                <p class="h4">{{ $harvest->crop->name ?? 'Cultivo Eliminado' }}</p>
                                <p class="text-muted small">Área: {{ $harvest->crop->area_name ?? 'N/A' }}</p>
                            </div>
                        </div>

                        {{-- Fecha de Cosecha --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-calendar-alt"></i> Fecha de Cosecha</label>
                                <p class="h4"><span class="badge badge-pill badge-primary">{{ date('d/m/Y', strtotime($harvest->harvest_date)) }}</span></p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Resultados de Producción</h6>

                    <div class="row row-show">
                        {{-- Cantidad Cosechada --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-weight-hanging"></i> Cantidad Cosechada</label>
                                <p class="h4">{{ number_format($harvest->quantity, 2) }} <span class="text-muted">{{ $harvest->unit }}</span></p>
                            </div>
                        </div>

                        {{-- Ubicación de Almacenamiento --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-warehouse"></i> Almacenamiento Inicial</label>
                                <p>{{ $harvest->storage_location ?? 'No especificado' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Costos</h6>

                    <div class="row row-show">
                        {{-- Costo Total --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-dollar-sign"></i> Costo Total de Cosecha</label>
                                <p class="h4 text-danger">${{ number_format($harvest->cost ?? 0, 2) }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
@endsection