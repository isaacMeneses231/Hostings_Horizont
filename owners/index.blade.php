@extends('layouts.panel')

@section('content')
    <div class="row">
        <div class="col col-table">
            <div class="card shadow">
                
                {{-- Encabezado de la Tarjeta (Botón y Título) --}}
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Listado de Propietarios</h3>
                        <a href="{{ route('owners.create') }}" class="btn btn-index">
                            <i class="fas fa-plus"></i> Registrar nuevo Propietario
                        </a>
                    </div>
                </div>

                {{-- Estructura de la Tabla --}}
                @if ($owners->count())
                <div class="table-responsive RESPONSIVE-TABLE">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col"><i class="fas fa-id-card"></i> ID</th>
                                <th scope="col"><i class="fas fa-user-circle"></i> Nombre Completo</th>
                                <th scope="col"><i class="fas fa-id-badge"></i> Identificación</th>
                                <th scope="col"><i class="fas fa-envelope"></i> Email</th>
                                <th scope="col"><i class="fas fa-phone"></i> Teléfono</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($owners as $owner)
                            <tr>
                                <td>
                                    <span class="badge badge-pill badge-primary">{{ $owner->id }}</span>
                                </td>
                                <td>{{ $owner->name }} {{ $owner->last_name }}</td>
                                <td>{{ $owner->identification_card ?? 'N/A' }}</td>
                                <td>{{ $owner->email }}</td>
                                <td>{{ $owner->telephone ?? 'N/A' }}</td>
                                <td style="white-space: nowrap; display: flex; align-items: center;">
                                    <a href="{{ route('owners.show', $owner) }}" class="btn btn-primary btn-sm btn-mostrar" style="margin-right: 5px;">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('owners.edit', $owner) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('owners.destroy', $owner) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar a este propietario?')">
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
                        {{-- Asume que $owners es una colección paginada --}}
                        {{-- {{ $owners->links() }} --}} 
                    </nav>
                </div>
                
                @else
                    <p class="alert alert-info card-body">No hay propietarios registrados.</p>
                @endif
            </div>
        </div>
    </div>
@endsection