@extends('layouts.panel') 
{{-- @section('title', 'User') --}} {{-- Puedes añadir el título si tu plantilla lo usa --}}

@section('content')
    <div class="row">
        <div class="col col-table">
            <div class="card shadow">
                
                {{-- 1. Encabezado de la Tarjeta (Botón y Título) --}}
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Usuarios</h3>
                        <a href="{{ route('users.create') }}" class="btn btn-index">
                            <i class="fas fa-plus"></i> Agregar nuevo Usuario
                        </a>
                    </div>
                </div>

                {{-- 2. Estructura de la Tabla (Solo se muestra si hay usuarios) --}}
                @if ($users->count())
                <div class="table-responsive RESPONSIVE-TABLE">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col"><i class="fas fa-id-card"></i> ID</th>
                                <th scope="col"><i class="fas fa-image"></i> Imagen</th>
                                <th scope="col"><i class="fas fa-user-circle"></i> Nombre</th>
                                <th scope="col"><i class="fas fa-envelope-square"></i> Email</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                            <tr>
                                <td>
                                    <span class="badge badge-pill badge-primary">{{ $user->id }}</span>
                                </td>
                                <td>
                                    <img src="{{ $user->image() }}" alt="Profile" style="width: 50px; height: 50px; border-radius: 50%;">
                                </td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td style="white-space: nowrap; display: flex; align-items: center;">
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-primary btn-sm btn-mostrar" style="margin-right: 5px;">
                                        <i class="fas fa-eye"></i> Ver
                                    </a>
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    
                                    @if (Auth::id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar a este usuario?')">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- 3. Paginación --}}
                <div class="card-footer py-4">
                    <nav aria-label="..." class="d-flex flex-wrap justify-content-center justify-content-lg-start">
                        {{-- Asegúrate de que $users es una colección paginada --}}
                        {{-- {{ $users->links() }} --}} 
                    </nav>
                </div>
                
                @else
                    <p class="alert alert-info card-body">No hay usuarios registrados.</p>
                @endif
            </div>
        </div>
    </div>
@endsection