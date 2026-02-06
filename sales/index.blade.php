@extends('layouts.panel')

@section('content')
    <div class="row">
        <div class="col col-table">
            <div class="card shadow">
                
                {{-- Encabezado de la Tarjeta (Botón y Título) --}}
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Listado de Ventas</h3>
                        <a href="{{ route('sales.create') }}" class="btn btn-index">
                            <i class="fas fa-plus"></i> Registrar nueva Venta
                        </a>
                    </div>
                </div>

                {{-- Estructura de la Tabla --}}
                @if ($sales->count())
                <div class="table-responsive RESPONSIVE-TABLE">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col"><i class="fas fa-id-card"></i> ID</th>
                                <th scope="col"><i class="fas fa-user-tag"></i> Cliente</th>
                                <th scope="col"><i class="fas fa-calendar-alt"></i> F. Venta</th>
                                <th scope="col"><i class="fas fa-cubes"></i> Producto (Cosecha)</th>
                                <th scope="col"><i class="fas fa-balance-scale"></i> Cantidad</th>
                                <th scope="col"><i class="fas fa-dollar-sign"></i> Monto Total</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sales as $sale)
                            <tr>
                                <td>
                                    <span class="badge badge-pill badge-primary">{{ $sale->id }}</span>
                                </td>
                                <td>{{ $sale->customer->name ?? 'N/A' }}</td>
                                <td>{{ date('d/m/Y', strtotime($sale->date)) }}</td>
                                <td>
                                    {{ $sale->harvest->product_name ?? 'Producto Desconocido' }}
                                    <span class="text-muted small d-block">(Cosecha #{{ $sale->harvest_id }})</span>
                                </td>
                                <td>{{ $sale->quantity }} {{ $sale->harvest->unit ?? '' }}</td>
                                <td><span class="text-success font-weight-bold">${{ number_format($sale->mount, 2) }}</span></td>
                                <td style="white-space: nowrap; display: flex; align-items: center;">
                                    <a href="{{ route('sales.show', $sale) }}" class="btn btn-primary btn-sm btn-mostrar" style="margin-right: 5px;">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('sales.edit', $sale) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('sales.destroy', $sale) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta venta?')">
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
                        {{-- Asume que $sales es una colección paginada --}}
                        {{-- {{ $sales->links() }} --}} 
                    </nav>
                </div>
                
                @else
                    <p class="alert alert-info card-body">No hay ventas registradas.</p>
                @endif
            </div>
        </div>
    </div>
@endsection