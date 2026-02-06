@extends('layouts.panel')

@section('content')
    <div class="row">
        <div class="col col-table">
            <div class="card shadow">
                
                {{-- Encabezado de la Tarjeta (Botón y Título) --}}
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Registro de Cosechas</h3>
                        <a href="{{ route('harvests.create') }}" class="btn btn-index">
                            <i class="fas fa-plus"></i> Registrar nueva Cosecha
                        </a>
                    </div>
                </div>

                {{-- Estructura de la Tabla --}}
                @if ($harvests->count())
                <div class="table-responsive RESPONSIVE-TABLE">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col"><i class="fas fa-id-card"></i> ID</th>
                                <th scope="col"><i class="fas fa-leaf"></i> Cultivo</th>
                                <th scope="col"><i class="fas fa-calendar-alt"></i> Fecha</th>
                                <th scope="col"><i class="fas fa-weight-hanging"></i> Cantidad</th>
                                <th scope="col"><i class="fas fa-warehouse"></i> Ubicación Almacenamiento</th>
                                <th scope="col"><i class="fas fa-dollar-sign"></i> Costo Total</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($harvests as $harvest)
                            <tr>
                                <td>
                                    <span class="badge badge-pill badge-primary">{{ $harvest->id }}</span>
                                </td>
                                <td>{{ $harvest->crop->name ?? 'N/A' }}</td>
                                <td>{{ date('d/m/Y', strtotime($harvest->harvest_date)) }}</td>
                                <td>**{{ number_format($harvest->quantity, 2) }}** {{ $harvest->unit }}</td>
                                <td>{{ $harvest->storage_location ?? 'N/A' }}</td>
                                <td>${{ number_format($harvest->cost ?? 0, 2) }}</td>
                                <td style="white-space: nowrap; display: flex; align-items: center;">
                                    <a href="{{ route('harvests.show', $harvest) }}" class="btn btn-primary btn-sm btn-mostrar" style="margin-right: 5px;">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('harvests.edit', $harvest) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('harvests.destroy', $harvest) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este registro de cosecha?')">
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
                        {{-- Asume que $harvests es una colección paginada --}}
                        {{-- {{ $harvests->links() }} --}} 
                    </nav>
                </div>
                
                @else
                    <p class="alert alert-info card-body">No hay registros de cosechas.</p>
                @endif
            </div>
        </div>
    </div>
@endsection