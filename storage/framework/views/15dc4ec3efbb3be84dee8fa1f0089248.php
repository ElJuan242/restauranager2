<?php $__env->startSection('title', 'Panel Principal'); ?>
<?php $__env->startSection('page-title', 'Panel Principal'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Bienvenido, <?php echo e(Auth::user()->name); ?> 👋</h1>
        <p class="text-muted mb-0" style="font-size:.88rem;">
            <?php echo e(now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY')); ?>

        </p>
    </div>
</div>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon gold"><i class="bi bi-box-seam-fill"></i></div>
            <div>
                <div class="stat-value"><?php echo e($stats['total_inventory']); ?></div>
                <div class="stat-label">Productos en Inventario</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div>
                <div class="stat-value"><?php echo e($stats['low_stock_count']); ?></div>
                <div class="stat-label">Productos con Stock Bajo</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-calendar-check-fill"></i></div>
            <div>
                <div class="stat-value"><?php echo e($stats['today_reservations']); ?></div>
                <div class="stat-label">Reservas Hoy</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-value"><?php echo e($stats['pending_reservations']); ?></div>
                <div class="stat-label">Reservas Pendientes</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="stat-value"><?php echo e($stats['confirmed_reservations']); ?></div>
                <div class="stat-label">Reservas Confirmadas</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-calendar2-range"></i></div>
            <div>
                <div class="stat-value"><?php echo e($stats['total_reservations']); ?></div>
                <div class="stat-label">Total Reservas</div>
            </div>
        </div>
    </div>
</div>

<!-- BOTTOM PANELS -->
<div class="row g-4">
    <!-- Próximas reservas -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-week me-2 text-muted"></i>Próximas Reservas</span>
                <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-sm btn-outline-gold">
                    Ver todas
                </a>
            </div>
            <div class="card-body p-0">
                <?php if($upcomingReservations->isEmpty()): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                        No hay reservas próximas
                    </div>
                <?php else: ?>
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Personas</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $upcomingReservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div class="fw-500"><?php echo e($res->client_name); ?></div>
                                    <?php if($res->table_number): ?>
                                        <small class="text-muted">Mesa <?php echo e($res->table_number); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><?php echo e($res->reservation_date->format('d/m/Y')); ?></div>
                                    <small class="text-muted"><?php echo e($res->reservation_date->format('H:i')); ?></small>
                                </td>
                                <td>
                                    <i class="bi bi-people me-1 text-muted"></i><?php echo e($res->people_count); ?>

                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($res->status_color); ?>">
                                        <?php echo e($res->status_label); ?>

                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Stock bajo -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Stock Bajo</span>
                <a href="<?php echo e(route('inventory.index', ['low_stock' => 1])); ?>" class="btn btn-sm btn-outline-gold">
                    Ver todos
                </a>
            </div>
            <div class="card-body p-0">
                <?php if($lowStockItems->isEmpty()): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-check-circle fs-2 d-block mb-2 text-success"></i>
                        Todo el inventario está en orden
                    </div>
                <?php else: ?>
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Mínimo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $lowStockItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <span class="low-stock-indicator"></span>
                                    <?php echo e($item->name); ?>

                                </td>
                                <td>
                                    <span class="text-danger fw-600">
                                        <?php echo e(number_format($item->quantity, 0)); ?> <?php echo e($item->unit); ?>

                                    </span>
                                </td>
                                <td class="text-muted"><?php echo e(number_format($item->min_stock, 0)); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Accesos directos -->
<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="d-flex gap-3 flex-wrap">
            <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-gold px-4">
                <i class="bi bi-plus-circle me-2"></i>Nueva Reserva
            </a>
            <a href="<?php echo e(route('inventory.create')); ?>" class="btn btn-outline-gold px-4">
                <i class="bi bi-plus-circle me-2"></i>Agregar Producto
            </a>
            <a href="<?php echo e(route('inventory.index')); ?>" class="btn btn-outline-secondary px-4">
                <i class="bi bi-box-seam me-2"></i>Ver Inventario
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\restauranager\resources\views\dashboard\index.blade.php ENDPATH**/ ?>