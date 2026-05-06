@extends('layouts.app')

@section('title', 'Reservas')
@section('page-title', 'Reservas')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-calendar-check me-2" style="color:var(--brand-gold)"></i>Reservas</h1>
        <p class="text-muted mb-0" style="font-size:.88rem;">Gestión de reservas del restaurante</p>
    </div>
    <a href="{{ route('reservations.create') }}" class="btn btn-gold px-4">
        <i class="bi bi-plus-lg me-2"></i>Nueva Reserva
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('reservations.index') }}" class="row g-2 align-items-end">
            <div class="col-sm-4 col-lg-4">
                <label class="form-label mb-1">Buscar cliente o mesa</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Nombre, teléfono o mesa..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-sm-2">
                <label class="form-label mb-1">Estado</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-3">
                <label class="form-label mb-1">Fecha</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-sm-2">
                <label class="form-label mb-1">Vista</label>
                <select name="filter" class="form-select">
                    <option value="upcoming" {{ request('filter','upcoming') == 'upcoming' ? 'selected' : '' }}>Próximas</option>
                    <option value="today" {{ request('filter') == 'today' ? 'selected' : '' }}>Hoy</option>
                    <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>Todas</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
                @if(request()->hasAny(['search','status','date']))
                    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Tabla -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-table me-2 text-muted"></i>Reservas
            <span class="badge bg-secondary ms-2">{{ $reservations->total() }}</span>
        </span>
    </div>
    <div class="card-body p-0">
        @if($reservations->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-25"></i>
                <p class="mb-0">No se encontraron reservas.</p>
                @if(!request()->hasAny(['search','status','date']))
                    <a href="{{ route('reservations.create') }}" class="btn btn-sm btn-gold mt-3">
                        Registrar primera reserva
                    </a>
                @endif
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Fecha y Hora</th>
                        <th>Personas</th>
                        <th>Mesa</th>
                        <th>Estado</th>
                        <th>Notas</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">{{ $res->id }}</td>
                        <td>
                            <div class="fw-500">{{ $res->client_name }}</div>
                            @if($res->client_phone)
                                <small class="text-muted">
                                    <i class="bi bi-telephone me-1"></i>{{ $res->client_phone }}
                                </small>
                            @endif
                        </td>
                        <td>
                            <div>{{ $res->reservation_date->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ $res->reservation_date->format('H:i') }}</small>
                        </td>
                        <td>
                            <i class="bi bi-people me-1 text-muted"></i>{{ $res->people_count }}
                        </td>
                        <td>
                            @if($res->table_number)
                                <span class="badge" style="background:#f5ede0;color:#8b6a1f;">
                                    Mesa {{ $res->table_number }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="badge bg-{{ $res->status_color }} border-0 dropdown-toggle"
                                        type="button" data-bs-toggle="dropdown" style="cursor:pointer;">
                                    {{ $res->status_label }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:150px;">
                                    @foreach($statuses as $key => $label)
                                        <li>
                                            <form method="POST" action="{{ route('reservations.status', $res) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $key }}">
                                                <button type="submit"
                                                    class="dropdown-item {{ $res->status == $key ? 'fw-600' : '' }}"
                                                    style="font-size:.85rem;">
                                                    @if($res->status == $key)
                                                        <i class="bi bi-check2 me-2"></i>
                                                    @endif
                                                    {{ $label }}
                                                </button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                        <td>
                            @if($res->notes)
                                <span title="{{ $res->notes }}" data-bs-toggle="tooltip">
                                    <i class="bi bi-chat-left-text text-muted"></i>
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="{{ route('reservations.show', $res) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('reservations.edit', $res) }}"
                                   class="btn btn-sm btn-outline-gold" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('reservations.destroy', $res) }}"
                                      onsubmit="return confirm('¿Eliminar reserva de {{ $res->client_name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($reservations->hasPages())
            <div class="p-3 border-top">
                {{ $reservations->links() }}
            </div>
        @endif
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Inicializar tooltips de Bootstrap
document.addEventListener('DOMContentLoaded', function () {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(el => new bootstrap.Tooltip(el));
});
</script>
@endpush
