@extends('layouts.app')

@section('title', 'Panel de Control')
@section('page-title', 'Panel de Control')

@section('content')
<div class="page-header">
    <div>
        <h1>Resumen del Panel de Control</h1>
        <p class="text-muted mb-0" style="font-size:.88rem;">
            Bienvenido de nuevo, {{ Auth::user()->name }}. Este es el estado actual de las operaciones de su restaurante.
        </p>
    </div>
</div>

<!-- STAT CARDS -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon gold"><i class="bi bi-box-seam-fill"></i></div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value">{{ number_format($stats['total_inventory']) }}</div>
                        <div class="stat-label">Artículos Totales</div>
                    </div>
                </div>
                <small class="text-success"><i class="bi bi-arrow-up"></i> +12% desde el mes pasado</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card" style="border-left: 4px solid #dc3545;">
            <div class="stat-icon red"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-value">{{ $stats['low_stock_count'] }}</div>
                        <div class="stat-label">Alertas de Stock Bajo</div>
                    </div>
                </div>
                <small class="text-danger fw-500">Acción requerida de inmediato</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="flex-grow-1">
                <div class="stat-value">{{ $stats['today_reservations'] }}</div>
                <div class="stat-label">Reservas de Hoy</div>
                <small class="text-muted">95% de capacidad alcanzada</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-hourglass-split"></i></div>
            <div class="flex-grow-1">
                <div class="stat-value">{{ $stats['pending_reservations'] }}</div>
                <div class="stat-label">Confirmaciones Pendientes</div>
                <small class="text-muted">Esperando respuesta del cliente</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div class="flex-grow-1">
                <div class="stat-value">{{ $stats['confirmed_reservations'] }}</div>
                <div class="stat-label">Mesas Confirmadas</div>
                <small class="text-muted">Para el servicio de esta noche</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-calendar2-range"></i></div>
            <div class="flex-grow-1">
                <div class="stat-value">{{ $stats['total_reservations'] }}</div>
                <div class="stat-label">Reservas Semanales</div>
                <small class="text-muted">Consistente con la semana pasada</small>
            </div>
        </div>
    </div>
</div>

<!-- BOTTOM PANELS -->
<div class="row g-4">
    <!-- Próximas reservas -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-week me-2 text-muted"></i>Próximas Reservas</span>
                <a href="{{ route('reservations.index') }}" class="btn btn-sm btn-outline-gold">
                    Ver Todo
                </a>
            </div>
            <div class="card-body p-0">
                @if($upcomingReservations->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                        No hay reservas próximas
                    </div>
                @else
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>Hora</th>
                                <th>Cliente</th>
                                <th>Personas</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingReservations->take(4) as $res)
                            <tr>
                                <td class="fw-500">{{ $res->reservation_date->format('H:i') }}</td>
                                <td>{{ $res->client_name }}</td>
                                <td>{{ $res->people_count }}</td>
                                <td>
                                    <span class="badge bg-{{ $res->status_color }}">
                                        {{ $res->status_label }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <!-- Stock bajo -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Alertas de Stock Bajo</span>
                <a href="{{ route('inventory.index', ['low_stock' => 1]) }}" class="btn btn-sm btn-outline-gold">
                    Gestionar Inventario
                </a>
            </div>
            <div class="card-body p-0">
                @if($lowStockItems->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-check-circle fs-2 d-block mb-2 text-success"></i>
                        Todo el inventario está en orden
                    </div>
                @else
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>Artículo</th>
                                <th>Categoría</th>
                                <th>Actual</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockItems->take(4) as $item)
                            <tr>
                                <td class="fw-500">{{ $item->name }}</td>
                                <td class="text-muted">{{ $item->category ?? 'General' }}</td>
                                <td class="text-danger fw-600">{{ number_format($item->quantity, 0) }} {{ $item->unit }}</td>
                                <td>
                                    <a href="{{ route('inventory.edit', $item->id) }}" class="btn btn-sm btn-outline-gold py-0" style="font-size:.8rem;">
                                        Reordenar
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Accesos directos -->
<div class="row g-3 mt-3">
    <div class="col-12">
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('reservations.create') }}" class="btn btn-gold px-4">
                <i class="bi bi-plus-circle me-2"></i>Nueva Reserva
            </a>
            <a href="{{ route('inventory.create') }}" class="btn btn-outline-gold px-4">
                <i class="bi bi-plus-circle me-2"></i>Agregar Producto
            </a>
            <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-box-seam me-2"></i>Ver Inventario
            </a>
        </div>
    </div>
</div>
@endsection
