@extends('layouts.app')

@section('title', 'Detalle Reserva')
@section('page-title', 'Reservas')

@section('content')
<div class="page-header">
    <div>
        <h1>Reserva #{{ $reservation->id }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('reservations.index') }}" class="text-muted">Reservas</a></li>
                <li class="breadcrumb-item active">Detalle</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-outline-gold">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event me-2 text-muted"></i>Detalle de la Reserva</span>
                <span class="badge bg-{{ $reservation->status_color }} fs-7">
                    {{ $reservation->status_label }}
                </span>
            </div>
            <div class="card-body p-4">

                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">Cliente</div>
                        <div class="fw-600 mt-1 fs-5">{{ $reservation->client_name }}</div>
                    </div>
                    @if($reservation->client_phone)
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">Teléfono</div>
                        <div class="mt-1">
                            <a href="tel:{{ $reservation->client_phone }}" class="text-decoration-none">
                                <i class="bi bi-telephone me-1"></i>{{ $reservation->client_phone }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($reservation->client_email)
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">Correo</div>
                        <div class="mt-1">
                            <a href="mailto:{{ $reservation->client_email }}" class="text-decoration-none">
                                <i class="bi bi-envelope me-1"></i>{{ $reservation->client_email }}
                            </a>
                        </div>
                    </div>
                    @endif
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">Fecha y Hora</div>
                        <div class="fw-600 mt-1" style="color:var(--brand-gold);">
                            <i class="bi bi-calendar3 me-2"></i>{{ $reservation->reservation_date->format('d/m/Y') }}
                        </div>
                        <div class="text-muted">
                            <i class="bi bi-clock me-2"></i>{{ $reservation->reservation_date->format('H:i') }}
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">Personas</div>
                        <div class="fw-700 fs-3 mt-1">
                            {{ $reservation->people_count }}
                            <small class="fs-6 fw-400 text-muted">personas</small>
                        </div>
                    </div>
                    @if($reservation->table_number)
                    <div class="col-sm-3">
                        <div class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">Mesa</div>
                        <div class="fw-700 fs-3 mt-1">
                            {{ $reservation->table_number }}
                        </div>
                    </div>
                    @endif
                    @if($reservation->notes)
                    <div class="col-12">
                        <div class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">Notas</div>
                        <div class="mt-2 p-3 rounded" style="background:#fdf9f2;border:1px solid #ede8df;">
                            <i class="bi bi-chat-left-quote me-2" style="color:var(--brand-gold);"></i>
                            {{ $reservation->notes }}
                        </div>
                    </div>
                    @endif
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">Registrada</div>
                        <div class="mt-1">{{ $reservation->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>

                <!-- Cambio rápido de estado -->
                <div class="mt-4 p-3 rounded" style="background:#f9f5ee;border:1px solid #ede8df;">
                    <div class="text-muted mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;">
                        Cambiar Estado
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach(\App\Models\Reservation::getStatuses() as $key => $label)
                            <form method="POST" action="{{ route('reservations.status', $reservation) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $key }}">
                                <button type="submit"
                                    class="btn btn-sm {{ $reservation->status == $key ? 'btn-gold' : 'btn-outline-secondary' }}">
                                    {{ $label }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>

                <hr style="border-color:#ede8df;" class="my-4">

                <div class="d-flex justify-content-between">
                    <form method="POST" action="{{ route('reservations.destroy', $reservation) }}"
                          onsubmit="return confirm('¿Está seguro de eliminar esta reserva?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-1"></i>Eliminar
                        </button>
                    </form>
                    <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-gold px-4">
                        <i class="bi bi-pencil me-2"></i>Editar Reserva
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
