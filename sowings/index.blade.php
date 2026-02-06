@extends('layouts.panel')

@section('content')
    <div class="row">
        <div class="col col-table">
            <div class="card shadow">
                
                {{-- Encabezado de la Tarjeta (Botón y Título) --}}
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Listado de Siembras/Cultivos</h3>
                        <a href="{{ route('sowings.create') }}" class="btn btn-index">
                            <i class="fas fa-plus"></i> Registrar nueva Siembra
                        </a>
                    </div>
                </div>

                {{-- Estructura de la Tabla --}}
                @if ($sowings->count())
                <div class="table-responsive RESPONSIVE-TABLE">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col"><i class="fas fa-id-card"></i> ID</th>
                                <th scope="col"><i class="fas fa-seedling"></i> Cultivo</th>
                                <th scope="col"><i class="fas fa-calendar-alt"></i> F. Siembra</th>
                                <th scope="col"><i class="fas fa-leaf"></i> Variedad</th>
                                <th scope="col"><i class="fas fa-globe-americas"></i> Área (Ha/M²)</th>
                                <th scope="col"><i class="fas fa-info-circle"></i> Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sowings as $sowing)
                            <tr>
                                <td>
                                    <span class="badge badge-pill badge-primary">{{ $sowing->id }}</span>
                                </td>
                                <td>
                                    {{ $sowing->crop->name ?? 'N/A' }} 
                                    <span class="text-muted small d-block">({{ $sowing->crop->area_name->name ?? 'N/A' }})</span>
                                </td>
                                <td>{{ date('d/m/Y', strtotime($sowing->sowing_date)) }}</td>
                                <td>{{ $sowing->crap_type }}</td>
                                <td>{{ $sowing->area_sown }}</td>
                                <td>
                                    <span class="badge badge-pill badge-info">{{ $sowing->status }}</span>
                                </td>
                                <td style="white-space: nowrap; display: flex; align-items: center;">
                                    <a href="{{ route('sowings.show', $sowing) }}" class="btn btn-primary btn-sm btn-mostrar" style="margin-right: 5px;">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('sowings.edit', $sowing) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('sowings.destroy', $sowing) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta siembra?')">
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
                        {{-- Asume que $sowings es una colección paginada --}}
                        {{-- {{ $sowings->links() }} --}} 
                    </nav>
                </div>
                
                @else
                    <p class="alert alert-info card-body">No hay siembras registradas.</p>
                @endif
            </div>
        </div>
    </div>
@endsection