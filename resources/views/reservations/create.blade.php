@extends('layouts.app')

@section('title', 'Nueva Reserva')
@section('page-title', 'Reservas')

@section('content')
<div class="page-header">
    <div>
        <h1>Nueva Reserva</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('reservations.index') }}" class="text-muted">Reservas</a></li>
                <li class="breadcrumb-item active">Nueva Reserva</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-calendar-plus me-2 text-muted"></i>Datos de la Reserva
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('reservations.store') }}">
                    @csrf

                    <h6 class="text-muted mb-3" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.08em;">
                        Información del Cliente
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label for="client_name" class="form-label">Nombre del Cliente <span class="text-danger">*</span></label>
                            <input type="text" id="client_name" name="client_name"
                                   class="form-control @error('client_name') is-invalid @enderror"
                                   value="{{ old('client_name') }}" placeholder="Nombre completo" required>
                            @error('client_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="client_phone" class="form-label">Teléfono</label>
                            <input type="text" id="client_phone" name="client_phone"
                                   class="form-control @error('client_phone') is-invalid @enderror"
                                   value="{{ old('client_phone') }}" placeholder="310 000 0000">
                            @error('client_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="client_email" class="form-label">Correo Electrónico</label>
                            <input type="email" id="client_email" name="client_email"
                                   class="form-control @error('client_email') is-invalid @enderror"
                                   value="{{ old('client_email') }}" placeholder="cliente@email.com">
                            @error('client_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr style="border-color:#ede8df;">

                    <h6 class="text-muted my-3" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.08em;">
                        Detalles de la Reserva
                    </h6>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="reservation_date" class="form-label">Fecha y Hora <span class="text-danger">*</span></label>
                            <input type="datetime-local" id="reservation_date" name="reservation_date"
                                   class="form-control @error('reservation_date') is-invalid @enderror"
                                   value="{{ old('reservation_date') }}"
                                   min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                                   required>
                            @error('reservation_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-3">
                            <label for="people_count" class="form-label">N° de Personas <span class="text-danger">*</span></label>
                            <input type="number" id="people_count" name="people_count"
                                   class="form-control @error('people_count') is-invalid @enderror"
                                   value="{{ old('people_count', 2) }}" min="1" max="50" required>
                            @error('people_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-3">
                            <label for="table_number" class="form-label">Mesa</label>
                            <input type="text" id="table_number" name="table_number"
                                   class="form-control @error('table_number') is-invalid @enderror"
                                   value="{{ old('table_number') }}" placeholder="Ej: 5">
                            @error('table_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-4">
                            <label for="status" class="form-label">Estado <span class="text-danger">*</span></label>
                            <select id="status" name="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                @foreach($statuses as $key => $label)
                                    <option value="{{ $key }}" {{ old('status', 'pending') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label">Notas adicionales</label>
                            <textarea id="notes" name="notes" rows="3"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      placeholder="Indicaciones especiales, alergias, ocasión especial...">{{ old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr class="my-4" style="border-color:#ede8df;">

                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary px-4">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-gold px-4">
                            <i class="bi bi-calendar-check me-2"></i>Guardar Reserva
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
