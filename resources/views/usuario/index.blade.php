@extends('layouts.app')

@section('title', 'Usuarios | Cooperativa de Agua')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">ADMINISTRACIÓN</p>
            <h1>Usuarios</h1>
            <p class="page-description">Administra las cuentas del personal y sus permisos de acceso.</p>
        </div>
        <a class="button button-primary" href="{{ route('usuarios.create') }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M16 20v-1.5a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4V20"/>
                <circle cx="9.5" cy="7" r="4"/>
                <path d="M19 8v6m-3-3h6"/>
            </svg>
            Nuevo usuario
        </a>
    </section>

    <section class="table-card meter-crud-card">
        <div class="table-card-heading">
            <div>
                <h2>Cuentas registradas</h2>
                <p>{{ $usuarios->total() }} {{ $usuarios->total() === 1 ? 'usuario registrado' : 'usuarios registrados' }}</p>
            </div>
        </div>
        <div class="table-scroll">
            <table class="crud-table user-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo electrónico</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="actions-heading">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td>
                                <div class="user-name-cell">
                                    <span class="avatar">{{ mb_substr($usuario->nombre, 0, 1) }}</span>
                                    <strong>{{ $usuario->nombre }}</strong>
                                    @if ((int) $usuario->id_usuario === (int) $currentUserId)
                                        <span class="current-user-label">Tú</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $usuario->correo }}</td>
                            <td><span class="role-badge">{{ $usuario->rol }}</span></td>
                            <td>
                                @if ($usuario->estado === 'activo')
                                    <span class="status-badge status-ok">Activo</span>
                                @else
                                    <span class="status-badge status-neutral">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="button button-small button-secondary" href="{{ route('usuarios.edit', $usuario->id_usuario) }}">Editar</a>
                                    @if ((int) $usuario->id_usuario !== (int) $currentUserId)
                                        <form method="POST" action="{{ route('usuarios.destroy', $usuario->id_usuario) }}" data-confirm-delete="¿Eliminar este usuario? Sus medidores o lecturas deben transferirse antes.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-small button-danger" type="submit">Eliminar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-empty">Aún no hay usuarios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($usuarios->hasPages())
            <div class="pagination-wrap">{{ $usuarios->links() }}</div>
        @endif
    </section>
@endsection
