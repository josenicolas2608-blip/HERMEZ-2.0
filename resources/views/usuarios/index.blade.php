@extends('layouts.dashboard')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Lista de Usuarios</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">Nuevo Usuario</a>
    </div>

    <form method="GET" action="{{ route('usuarios.index') }}" class="mb-3">
        <label for="role">Filtrar por rol:</label>
        <select name="role" id="role" onchange="this.form.submit()">
            <option value="">Todos</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ $roleId == $role->id ? 'selected' : '' }}>
                    {{ $role->nombre }}
                </option>
            @endforeach
        </select>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role->nombre ?? 'Sin rol' }}</td>
                <td>
                    <a href="{{ route('usuarios.edit', $user->id) }}" class="btn btn-warning btn-sm">Editar</a>

                    <form action="{{ route('usuarios.destroy', $user->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No hay usuarios registrados.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
</div>
@endsection
