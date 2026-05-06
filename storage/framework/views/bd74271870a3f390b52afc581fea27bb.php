<?php $__env->startSection('title', 'Reservas'); ?>
<?php $__env->startSection('page-title', 'Reservas'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1><i class="bi bi-calendar-check me-2" style="color:var(--brand-gold)"></i>Reservas</h1>
        <p class="text-muted mb-0" style="font-size:.88rem;">Gestión de reservas del restaurante</p>
    </div>
    <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-gold px-4">
        <i class="bi bi-plus-lg me-2"></i>Nueva Reserva
    </a>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="<?php echo e(route('reservations.index')); ?>" class="row g-2 align-items-end">
            <div class="col-sm-4 col-lg-4">
                <label class="form-label mb-1">Buscar cliente o mesa</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Nombre, teléfono o mesa..." value="<?php echo e(request('search')); ?>">
                </div>
            </div>
            <div class="col-sm-2">
                <label class="form-label mb-1">Estado</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(request('status') == $key ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-sm-3">
                <label class="form-label mb-1">Fecha</label>
                <input type="date" name="date" class="form-control" value="<?php echo e(request('date')); ?>">
            </div>
            <div class="col-sm-2">
                <label class="form-label mb-1">Vista</label>
                <select name="filter" class="form-select">
                    <option value="upcoming" <?php echo e(request('filter','upcoming') == 'upcoming' ? 'selected' : ''); ?>>Próximas</option>
                    <option value="today" <?php echo e(request('filter') == 'today' ? 'selected' : ''); ?>>Hoy</option>
                    <option value="all" <?php echo e(request('filter') == 'all' ? 'selected' : ''); ?>>Todas</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
                <?php if(request()->hasAny(['search','status','date'])): ?>
                    <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-outline-secondary">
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
            <i class="bi bi-table me-2 text-muted"></i>Reservas
            <span class="badge bg-secondary ms-2"><?php echo e($reservations->total()); ?></span>
        </span>
    </div>
    <div class="card-body p-0">
        <?php if($reservations->isEmpty()): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-calendar-x fs-1 d-block mb-3 opacity-25"></i>
                <p class="mb-0">No se encontraron reservas.</p>
                <?php if(!request()->hasAny(['search','status','date'])): ?>
                    <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-sm btn-gold mt-3">
                        Registrar primera reserva
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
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
                    <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;"><?php echo e($res->id); ?></td>
                        <td>
                            <div class="fw-500"><?php echo e($res->client_name); ?></div>
                            <?php if($res->client_phone): ?>
                                <small class="text-muted">
                                    <i class="bi bi-telephone me-1"></i><?php echo e($res->client_phone); ?>

                                </small>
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
                            <?php if($res->table_number): ?>
                                <span class="badge" style="background:#f5ede0;color:#8b6a1f;">
                                    Mesa <?php echo e($res->table_number); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="badge bg-<?php echo e($res->status_color); ?> border-0 dropdown-toggle"
                                        type="button" data-bs-toggle="dropdown" style="cursor:pointer;">
                                    <?php echo e($res->status_label); ?>

                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:150px;">
                                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <form method="POST" action="<?php echo e(route('reservations.status', $res)); ?>">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                                <input type="hidden" name="status" value="<?php echo e($key); ?>">
                                                <button type="submit"
                                                    class="dropdown-item <?php echo e($res->status == $key ? 'fw-600' : ''); ?>"
                                                    style="font-size:.85rem;">
                                                    <?php if($res->status == $key): ?>
                                                        <i class="bi bi-check2 me-2"></i>
                                                    <?php endif; ?>
                                                    <?php echo e($label); ?>

                                                </button>
                                            </form>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </td>
                        <td>
                            <?php if($res->notes): ?>
                                <span title="<?php echo e($res->notes); ?>" data-bs-toggle="tooltip">
                                    <i class="bi bi-chat-left-text text-muted"></i>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end">
                                <a href="<?php echo e(route('reservations.show', $res)); ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('reservations.edit', $res)); ?>"
                                   class="btn btn-sm btn-outline-gold" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="<?php echo e(route('reservations.destroy', $res)); ?>"
                                      onsubmit="return confirm('¿Eliminar reserva de <?php echo e($res->client_name); ?>?')">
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
        <?php if($reservations->hasPages()): ?>
            <div class="p-3 border-top">
                <?php echo e($reservations->links()); ?>

            </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Inicializar tooltips de Bootstrap
document.addEventListener('DOMContentLoaded', function () {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(el => new bootstrap.Tooltip(el));
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\restauranager\resources\views/reservations/index.blade.php ENDPATH**/ ?>