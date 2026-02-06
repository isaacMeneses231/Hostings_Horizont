@extends('layouts.panel')

@section('content')
    <div class="col-xl-12 order-xl-1 show-con">
        <div class="card bg-secondary shadow">
            
            <div class="card-header bg-white border-0">
                <div class="row-header align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0"><i class="fas fa-newspaper"></i> Detalles del Propietario: {{ $owner->name }} {{ $owner->last_name }}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="{{ route('owners.edit', $owner) }}" class="btn btn-sm btn-info btn-mostrar">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('owners.index') }}" class="btn btn-sm btn-index btn-mostrar">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <h6 class="heading-small text-muted mb-4">Información Personal</h6>
                <div class="pl-lg-4">
                    
                    <div class="row row-show">
                        {{-- Nombre Completo --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-user-circle"></i> Nombre Completo</label>
                                <p class="h4">{{ $owner->name }} {{ $owner->last_name }}</p>
                            </div>
                        </div>

                        {{-- Cédula / Identificación --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-id-card"></i> Identificación</label>
                                <p>{{ $owner->identification_card ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Datos de Contacto</h6>

                    <div class="row row-show">
                        {{-- Email --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-envelope"></i> Email</label>
                                <p>{{ $owner->email }}</p>
                            </div>
                        </div>

                        {{-- Teléfono --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-phone"></i> Teléfono</label>
                                <p>{{ $owner->telephone ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="heading-small text-muted mb-4">Ubicación</h6>
                    
                    <div class="row row-show">
                        {{-- Dirección --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label"><i class="fas fa-map-marker-alt"></i> Dirección</label>
                                <p class="text-wrap">{{ $owner->address ?? 'No especificada' }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
@endsection