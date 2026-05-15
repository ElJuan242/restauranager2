<?php $__env->startSection('title', $inventory->name); ?>
<?php $__env->startSection('page-title', 'Inventario'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1><?php echo e($inventory->name); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:.85rem;">
                <li class="breadcrumb-item"><a href="<?php echo e(route('inventory.index')); ?>" class="text-muted">Inventario</a></li>
                <li class="breadcrumb-item active">Detalle</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('inventory.edit', $inventory)); ?>" class="btn btn-outline-gold">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        <a href="<?php echo e(route('inventory.index')); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-info-circle me-2 text-muted"></i>Detalle del Producto</span>
                <?php if($inventory->isLowStock()): ?>
                    <span class="badge bg-danger fs-7">
                        <span class="low-stock-indicator"></span>Stock bajo
                    </span>
                <?php else: ?>
                    <span class="badge bg-success">Stock normal</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em;">Nombre</div>
                        <div class="fw-600 mt-1"><?php echo e($inventory->name); ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em;">Categoría</div>
                        <span class="badge mt-1" style="background:#f5ede0; color:#8b6a1f;"><?php echo e(ucfirst($inventory->category)); ?></span>
                    </div>
                    <?php if($inventory->description): ?>
                    <div class="col-12">
                        <div class="text-muted" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em;">Descripción</div>
                        <div class="mt-1"><?php echo e($inventory->description); ?></div>
                    </div>
                    <?php endif; ?>
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em;">Cantidad Actual</div>
                        <div class="fw-700 fs-4 mt-1 <?php echo e($inventory->isLowStock() ? 'text-danger' : 'text-success'); ?>">
                            <?php echo e(number_format($inventory->quantity, 2)); ?>

                            <small class="fs-6 fw-400 text-muted"><?php echo e($inventory->unit); ?></small>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em;">Stock Mínimo</div>
                        <div class="fw-600 fs-5 mt-1">
                            <?php echo e(number_format($inventory->min_stock, 2)); ?>

                            <small class="fs-6 fw-400 text-muted"><?php echo e($inventory->unit); ?></small>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em;">Precio Unitario</div>
                        <div class="fw-700 fs-4 mt-1" style="color:var(--brand-gold);">
                            <?php echo e($inventory->formatted_price); ?>

                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em;">Registrado</div>
                        <div class="mt-1"><?php echo e($inventory->created_at->format('d/m/Y H:i')); ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em;">Última actualización</div>
                        <div class="mt-1"><?php echo e($inventory->updated_at->diffForHumans()); ?></div>
                    </div>
                </div>

                <hr style="border-color:#ede8df;" class="my-4">

                <div class="d-flex justify-content-between">
                    <form method="POST" action="<?php echo e(route('inventory.destroy', $inventory)); ?>"
                          onsubmit="return confirm('¿Está seguro de eliminar este producto?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-1"></i>Eliminar
                        </button>
                    </form>
                    <a href="<?php echo e(route('inventory.edit', $inventory)); ?>" class="btn btn-gold px-4">
                        <i class="bi bi-pencil me-2"></i>Editar Producto
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\restauranager\resources\views/inventory/show.blade.php ENDPATH**/ ?>