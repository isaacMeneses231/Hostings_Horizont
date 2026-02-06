@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Detalles de la Venta #{{ $sale->id }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('sales.edit', $sale) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar Venta
                        </a>
                        <a href="{{ route('sales.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información del Producto y Cliente</h6>
                <div class="pl-lg-4">
                    
                    <div class="row row-show">
                        {{-- Cosecha de Origen --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-hand-holding-box"></i> Cosecha de Origen</label>
                                <p>ID #{{ $sale->harvest->id ?? 'N/A' }} - {{ $sale->harvest->product_name ?? 'Producto Desconocido' }}</p>
                                <p class="text-muted small">Cantidad en Venta: {{ $sale->quantity ?? 0 }} {{ $sale->harvest->unit ?? 'unidades' }}</p>
                            </div>
                        </div>

                        {{-- Cliente --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-user-tag"></i> Cliente</label>
                                <p>{{ $sale->customer->name ?? 'N/A' }}</p>
                                <p class="text-muted small">Teléfono: {{ $sale->customer->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Detalles Económicos</h6>

                    <div class="row row-show">
                        {{-- Fecha de Venta --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-calendar-alt"></i> Fecha de Venta</label>
                                <p>{{ date('d/m/Y', strtotime($sale->date)) }}</p>
                            </div>
                        </div>

                        {{-- Cantidad Vendida --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-balance-scale"></i> Cantidad Vendida</label>
                                <p>{{ $sale->quantity }} {{ $sale->harvest->unit ?? 'unidades' }}</p>
                            </div>
                        </div>

                        {{-- Monto Total --}}
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-dollar-sign"></i> Monto Total</label>
                                <p class="h4 text-success">${{ number_format($sale->mount, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Descripción</h6>

                    <div class="row row-show">
                        {{-- Descripción --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-file-alt"></i> Notas de Venta</label>
                                <p class="text-wrap">{{ $sale->description ?? 'Sin descripción.' }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
@endsection