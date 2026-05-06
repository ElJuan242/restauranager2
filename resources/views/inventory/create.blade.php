@extends('layouts.app')

@section('title', 'Nuevo Producto')
@section('page-title', 'Inventario')

@section('content')
<div class="page-header">
    <div>
        <h1>Nuevo Producto</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('inventory.index') }}" class="text-muted">Inventario</a></li>
                <li class="breadcrumb-item active">Nuevo Producto</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-plus-circle me-2 text-muted"></i>Información del Producto
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('inventory.store') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-sm-8">
                            <label for="name" class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Ej: Pollo entero" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-4">
                            <label for="category" class="form-label">Categoría <span class="text-danger">*</span></label>
                            <select id="category" name="category"
                                    class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Seleccionar...</option>
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Descripción</label>
                            <textarea id="description" name="description" rows="2"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Descripción opcional del producto...">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-4">
                            <label for="quantity" class="form-label">Cantidad <span class="text-danger">*</span></label>
                            <input type="number" id="quantity" name="quantity" step="0.01" min="0"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', 0) }}" required>
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-4">
                            <label for="unit" class="form-label">Unidad <span class="text-danger">*</span></label>
                            <select id="unit" name="unit"
                                    class="form-select @error('unit') is-invalid @enderror" required>
                                @foreach(['unidades','kg','g','litros','ml','porciones','cajas','bolsas'] as $u)
                                    <option value="{{ $u }}" {{ old('unit') == $u ? 'selected' : '' }}>{{ ucfirst($u) }}</option>
                                @endforeach
                            </select>
                            @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-4">
                            <label for="min_stock" class="form-label">Stock Mínimo <span class="text-danger">*</span></label>
                            <input type="number" id="min_stock" name="min_stock" step="0.01" min="0"
                                   class="form-control @error('min_stock') is-invalid @enderror"
                                   value="{{ old('min_stock', 0) }}" required>
                            @error('min_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-sm-6">
                            <label for="price" class="form-label">Precio Unitario (COP) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" id="price" name="price" step="0.01" min="0"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', 0) }}" required>
                            </div>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr class="my-4" style="border-color:#ede8df;">

                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary px-4">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-gold px-4">
                            <i class="bi bi-check-lg me-2"></i>Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
