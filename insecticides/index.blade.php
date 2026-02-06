@extends('layouts.panel')

@section('content')
    <div class="row">
        <div class="col col-table">
            <div class="card shadow">
                
                {{-- Encabezado de la Tarjeta (Botón y Título) --}}
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Inventario de Insecticidas</h3>
                        <a href="{{ route('insecticides.create') }}" class="btn btn-index">
                            <i class="fas fa-plus"></i> Registrar nuevo Insecticida
                        </a>
                    </div>
                </div>

                {{-- Estructura de la Tabla --}}
                @if ($insecticides->count())
                <div class="table-responsive RESPONSIVE-TABLE">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col"><i class="fas fa-id-card"></i> ID</th>
                                <th scope="col"><i class="fas fa-barcode"></i> Nombre Comercial</th>
                                <th scope="col"><i class="fas fa-flask"></i> Ingrediente Activo</th>
                                <th scope="col"><i class="fas fa-vial"></i> Dosis Rec.</th>
                                <th scope="col"><i class="fas fa-tag"></i> Tipo</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($insecticides as $insecticide)
                            <tr>
                                <td>
                                    <span class="badge badge-pill badge-primary">{{ $insecticide->id }}</span>
                                </td>
                                <td>{{ $insecticide->name }}</td>
                                <td>{{ $insecticide->active_ingredient }}</td>
                                <td>{{ number_format($insecticide->recomended_dose ?? 0, 2) }} {{ $insecticide->measure ?? '' }}</td>
                                <td><span class="badge badge-pill badge-success">{{ $insecticide->type_insecticide ?? 'N/A' }}</span></td>
                                <td style="white-space: nowrap; display: flex; align-items: center;">
                                    <a href="{{ route('insecticides.show', $insecticide) }}" class="btn btn-primary btn-sm btn-mostrar" style="margin-right: 5px;">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('insecticides.edit', $insecticide) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('insecticides.destroy', $insecticide) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este insecticida?')">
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
                        {{-- Asume que $insecticides es una colección paginada --}}
                        {{-- {{ $insecticides->links() }} --}} 
                    </nav>
                </div>
                
                @else
                    <p class="alert alert-info card-body">No hay insecticidas registrados en el inventario.</p>
                @endif
            </div>
        </div>
    </div>
@endsection