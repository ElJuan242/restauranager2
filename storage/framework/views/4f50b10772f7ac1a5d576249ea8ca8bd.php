<?php $__env->startSection('title', 'Inventario'); ?>
<?php $__env->startSection('page-title', 'Inventario'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1><i class="bi bi-box-seam me-2" style="color:var(--brand-gold)"></i>Inventario</h1>
        <p class="text-muted mb-0" style="font-size:.88rem;">
            Gestión de productos y materiales del restaurante
        </p>
    </div>
    <a href="<?php echo e(route('inventory.create')); ?>" class="btn btn-gold px-4">
        <i class="bi bi-plus-lg me-2"></i>Nuevo Producto
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('inventory.index')); ?>" class="row g-2 align-items-end">
            <div class="col-sm-4 col-lg-5">
                <label class="form-label mb-1">Buscar</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Nombre o categoría..." value="<?php echo e(request('search')); ?>">
                </div>
            </div>
            <div class="col-sm-3 col-lg-3">
                <label class="form-label mb-1">Categoría</label>
                <select name="category" class="form-select">
                    <option value="">Todas</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(request('category') == $key ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-sm-2">
                <div class="form-check mt-4 pt-1">
                    <input class="form-check-input" type="checkbox" name="low_stock" id="lowStock"
                           value="1" <?php echo e(request('low_stock') ? 'checked' : ''); ?>>
                    <label class="form-check-label" for="lowStock" style="font-size:.86rem;">
                        Solo stock bajo
                    </label>
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
                <?php if(request()->hasAny(['search','category','low_stock'])): ?>
                    <a href="<?php echo e(route('inventory.index')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabla -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-table me-2 text-muted"></i>
            Productos
            <span class="badge bg-secondary ms-2"><?php echo e($items->total()); ?></span>
        </span>
        <?php if(request('low_stock')): ?>
            <span class="badge bg-danger">
                <span class="low-stock-indicator"></span>Mostrando stock bajo
            </span>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <?php if($items->isEmpty()): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-box-seam fs-1 d-block mb-3 opacity-25"></i>
                <p class="mb-0">No se encontraron productos.</p>
                <?php if(request()->hasAny(['search','category','low_stock'])): ?>
                    <a href="<?php echo e(route('inventory.index')); ?>" class="btn btn-sm btn-outline-secondary mt-3">
                        Limpiar filtros
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('inventory.create')); ?>" class="btn btn-sm btn-gold mt-3">
                        Agregar primer producto
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Cantidad</th>
                        <th>Precio Unit.</th>
                        <th>Stock Mín.</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;"><?php echo e($item->id); ?></td>
                        <td>
                            <div class="fw-500">
                                <?php if($item->isLowStock()): ?>
                                    <span class="low-stock-indicator" title="Stock bajo"></span>
                                <?php endif; ?>
                                <?php echo e($item->name); ?>

                            </div>
                            <?php if($item->description): ?>
                                <small class="text-muted"><?php echo e(Str::limit($item->description, 40)); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge" style="background:#f5ede0; color:#8b6a1f; font-weight:500;">
                                <?php echo e(ucfirst($item->category)); ?>

                            </span>
                        </td>
                        <td>
                            <span class="<?php echo e($item->isLowStock() ? 'text-danger fw-600' : 'text-dark'); ?>">
                                <?php echo e(number_format($item->quantity, 2)); ?>

                            </span>
                            <small class="text-muted ms-1"><?php echo e($item->unit); ?></small>
                        </td>
                        <td><?php echo e($item->formatted_price); ?></td>
                        <td class="text-muted"><?php echo e(number_format($item->min_stock, 0)); ?> <?php echo e($item->unit); ?></td>
                        <td>
                            <?php if($item->isLowStock()): ?>
                                <span class="badge bg-danger">Stock bajo</span>
                            <?php else: ?>
                                <span class="badge bg-success">Normal</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="<?php echo e(route('inventory.show', $item)); ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-success"
                                        title="Ajustar cantidad"
                                        data-bs-toggle="modal" data-bs-target="#adjustModal"
                                        data-id="<?php echo e($item->id); ?>"
                                        data-name="<?php echo e($item->name); ?>"
                                        data-quantity="<?php echo e($item->quantity); ?>"
                                        data-unit="<?php echo e($item->unit); ?>">
                                    <i class="bi bi-plus-circle"></i><i class="bi bi-dash-circle"></i>
                                </button>
                                <a href="<?php echo e(route('inventory.edit', $item)); ?>"
                                   class="btn btn-sm btn-outline-gold" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="<?php echo e(route('inventory.destroy', $item)); ?>"
                                      onsubmit="return confirm('¿Eliminar el producto \'<?php echo e($item->name); ?>\'?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php if($items->hasPages()): ?>
            <div class="p-3 border-top">
                <?php echo e($items->links()); ?>

            </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<!-- Modal Ajustar Cantidad -->
<div class="modal fade" id="adjustModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="" id="adjustForm">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-slash-minus me-2 text-success"></i>Ajustar Cantidad</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2" id="adjustProductName" style="font-weight:600;font-size:1.05rem;"></p>
                    <p class="text-muted mb-3" style="font-size:.85rem;">
                        Stock actual: <strong id="adjustCurrentQty"></strong>
                    </p>
                    <div class="mb-3">
                        <label class="form-label">Cantidad a ajustar</label>
                        <input type="number" name="adjustment" id="adjustAmount"
                               class="form-control" step="0.01" min="0" required
                               placeholder="0.00">
                    </div>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="operation"
                                   id="opAdd" value="add" checked>
                            <label class="form-check-label text-success fw-500" for="opAdd">
                                <i class="bi bi-plus-circle"></i> Agregar
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="operation"
                                   id="opSubtract" value="subtract">
                            <label class="form-check-label text-danger fw-500" for="opSubtract">
                                <i class="bi bi-dash-circle"></i> Restar
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-lg me-1"></i>Aplicar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('adjustModal');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        const quantity = btn.getAttribute('data-quantity');
        const unit = btn.getAttribute('data-unit');

        document.getElementById('adjustProductName').textContent = name;
        document.getElementById('adjustCurrentQty').textContent =
            parseFloat(quantity).toLocaleString('es-CO', {minimumFractionDigits: 2}) + ' ' + unit;
        document.getElementById('adjustAmount').value = '';
        document.getElementById('adjustForm').action =
            '<?php echo e(url('inventory')); ?>/' + id + '/adjust-quantity';
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\restauranager\resources\views/inventory/index.blade.php ENDPATH**/ ?>