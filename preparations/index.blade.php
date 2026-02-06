@extends('layouts.panel')

@section('content')
    <div class="row">
        <div class="col col-table">
            <div class="card shadow">
                
                {{-- Encabezado de la Tarjeta (Botón y Título) --}}
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Registros de Producción</h3>
                        <a href="{{ route('productions.create') }}" class="btn btn-index">
                            <i class="fas fa-plus"></i> Registrar nueva Producción
                        </a>
                    </div>
                </div>

                {{-- Estructura de la Tabla --}}
                @if ($productions->count())
                <div class="table-responsive RESPONSIVE-TABLE">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col"><i class="fas fa-id-card"></i> ID</th>
                                <th scope="col"><i class="fas fa-map-marked-alt"></i> Área</th>
                                <th scope="col"><i class="fas fa-seedling"></i> Cultivo Producido</th>
                                <th scope="col"><i class="fas fa-star-half-alt"></i> Calidad</th>
                                <th scope="col"><i class="fas fa-calendar-alt"></i> F. Registro</th>
                                <th scope="col">Asociación Principal</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productions as $production)
                            <tr>
                                <td>
                                    <span class="badge badge-pill badge-primary">{{ $production->id }}</span>
                                </td>
                                <td>{{ $production->area->name ?? 'N/A' }}</td>
                                <td>{{ $production->cropType->name ?? 'N/A' }}</td>
                                <td><span class="badge badge-pill badge-info">{{ $production->quality }}</span></td>
                                <td>{{ date('d/m/Y', strtotime($production->date_production)) }}</td>
                                <td>
                                    @if($production->harvest_id)
                                        <span class="text-success small">Cosecha #{{ $production->harvest_id }}</span>
                                    @elseif($production->sowing_id)
                                        <span class="text-primary small">Siembra #{{ $production->sowing_id }}</span>
                                    @elseif($production->preparation_id)
                                        <span class="text-warning small">Preparación #{{ $production->preparation_id }}</span>
                                    @else
                                        <span class="text-muted small">Ninguna</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap; display: flex; align-items: center;">
                                    <a href="{{ route('productions.show', $production) }}" class="btn btn-primary btn-sm btn-mostrar" style="margin-right: 5px;">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('productions.edit', $production) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('productions.destroy', $production) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este registro de producción?')">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div class="card-footer py-4">
                    <nav aria-label="..." class="d-flex flex-wrap justify-content-center justify-content-lg-start">
                        {{-- Asume que $productions es una colección paginada --}}
                        {{-- {{ $productions->links() }} --}} 
                    </nav>
                </div>
                
                @else
                    <p class="alert alert-info card-body">No hay registros de producción.</p>
                @endif
            </div>
        </div>
    </div>
@endsection