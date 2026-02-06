@extends('layouts.panel')

@section('content')
    <div class="row">
        <div class="col col-table">
            <div class="card shadow">
                
                {{-- Encabezado de la Tarjeta (Botón y Título) --}}
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Registros Post-Cosecha</h3>
                        <a href="{{ route('post-harvests.create') }}" class="btn btn-index">
                            <i class="fas fa-plus"></i> Registrar nuevo Proceso
                        </a>
                    </div>
                </div>

                {{-- Estructura de la Tabla --}}
                @if ($postHarvests->count())
                <div class="table-responsive RESPONSIVE-TABLE">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col"><i class="fas fa-id-card"></i> ID</th>
                                <th scope="col"><i class="fas fa-box-open"></i> Cosecha ID</th>
                                <th scope="col"><i class="fas fa-tools"></i> Tipo de Proceso</th>
                                <th scope="col"><i class="fas fa-weight-hanging"></i> Cantidad Resultante</th>
                                <th scope="col"><i class="fas fa-calendar-alt"></i> Fecha</th>
                                <th scope="col"><i class="fas fa-dollar-sign"></i> Costo</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($postHarvests as $postHarvest)
                            <tr>
                                <td>
                                    <span class="badge badge-pill badge-primary">{{ $postHarvest->id }}</span>
                                </td>
                                <td>#{{ $postHarvest->harvest_id }}</td>
                                <td><span class="badge badge-pill badge-warning">{{ $postHarvest->activity_type }}</span></td>
                                <td>{{ number_format($postHarvest->quantity_output, 2) }} {{ $postHarvest->unit }}</td>
                                <td>{{ date('d/m/Y', strtotime($postHarvest->activity_date)) }}</td>
                                <td>${{ number_format($postHarvest->cost ?? 0, 2) }}</td>
                                <td style="white-space: nowrap; display: flex; align-items: center;">
                                    <a href="{{ route('post-harvests.show', $postHarvest) }}" class="btn btn-primary btn-sm btn-mostrar" style="margin-right: 5px;">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('post-harvests.edit', $postHarvest) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('post-harvests.destroy', $postHarvest) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este registro Post-Cosecha?')">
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
                        {{-- Asume que $postHarvests es una colección paginada --}}
                        {{-- {{ $postHarvests->links() }} --}} 
                    </nav>
                </div>
                
                @else
                    <p class="alert alert-info card-body">No hay registros de actividades Post-Cosecha.</p>
                @endif
            </div>
        </div>
    </div>
@endsection