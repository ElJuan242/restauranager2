<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'RestauManager'); ?> – Sistema de Gestión</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-dark:   #1a1208;
            --brand-gold:   #c9a84c;
            --brand-gold-l: #e8c96a;
            --brand-cream:  #fdf6e3;
            --brand-warm:   #f5ede0;
            --sidebar-w:    260px;
            --topbar-h:     64px;
            --radius:       12px;
            --shadow:       0 2px 16px rgba(0,0,0,0.08);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--brand-cream);
            color: var(--brand-dark);
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--brand-dark);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(201,168,76,.2);
        }

        .sidebar-brand .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--brand-gold);
            line-height: 1;
        }

        .sidebar-brand .logo-sub {
            font-size: .72rem;
            color: rgba(255,255,255,.45);
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .sidebar-nav { padding: 20px 12px; flex: 1; }

        .nav-label {
            font-size: .65rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
            padding: 8px 12px 6px;
            margin-top: 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,.65);
            text-decoration: none;
            font-size: .9rem;
            font-weight: 400;
            transition: all .2s;
            margin-bottom: 2px;
        }

        .sidebar-link i { font-size: 1.1rem; width: 20px; text-align: center; }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(201,168,76,.15);
            color: var(--brand-gold-l);
        }

        .sidebar-link.active {
            font-weight: 600;
            background: rgba(201,168,76,.2);
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        /* ── TOPBAR ── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #ede8df;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 900;
            box-shadow: 0 1px 8px rgba(0,0,0,.05);
        }

        .topbar-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--brand-dark);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand-gold), #8b6a1f);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: .95rem;
        }

        .user-name {
            font-size: .88rem;
            font-weight: 500;
            color: var(--brand-dark);
        }

        .user-role {
            font-size: .72rem;
            color: #9b8e7a;
        }

        /* ── MAIN CONTENT ── */
        .main-content {
            margin-left: var(--sidebar-w);
            margin-top: var(--topbar-h);
            padding: 28px 32px;
            min-height: calc(100vh - var(--topbar-h));
        }

        /* ── CARDS ── */
        .card {
            border: 1px solid #ede8df;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            background: #fff;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #ede8df;
            padding: 18px 24px;
            border-radius: var(--radius) var(--radius) 0 0 !important;
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
        }

        /* ── STAT CARDS ── */
        .stat-card {
            background: #fff;
            border-radius: var(--radius);
            border: 1px solid #ede8df;
            padding: 22px 24px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 18px;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(0,0,0,.1);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-icon.gold   { background: rgba(201,168,76,.15); color: var(--brand-gold); }
        .stat-icon.red    { background: rgba(220,53,69,.12);  color: #dc3545; }
        .stat-icon.green  { background: rgba(25,135,84,.12);  color: #198754; }
        .stat-icon.blue   { background: rgba(13,110,253,.12); color: #0d6efd; }
        .stat-icon.orange { background: rgba(253,126,20,.12); color: #fd7e14; }
        .stat-icon.purple { background: rgba(111,66,193,.12); color: #6f42c1; }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            font-weight: 700;
            line-height: 1;
            color: var(--brand-dark);
        }

        .stat-label {
            font-size: .8rem;
            color: #9b8e7a;
            margin-top: 4px;
        }

        /* ── TABLES ── */
        .table-clean th {
            background: var(--brand-warm);
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6b5e4e;
            font-weight: 600;
            border-bottom: 1px solid #ede8df;
            padding: 12px 16px;
        }

        .table-clean td {
            padding: 12px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f3ede5;
            font-size: .9rem;
        }

        .table-clean tbody tr:hover { background: #fdf9f2; }
        .table-clean tbody tr:last-child td { border-bottom: none; }

        /* ── BUTTONS ── */
        .btn-gold {
            background: var(--brand-gold);
            border-color: var(--brand-gold);
            color: var(--brand-dark);
            font-weight: 600;
        }

        .btn-gold:hover {
            background: #b8942f;
            border-color: #b8942f;
            color: var(--brand-dark);
        }

        .btn-outline-gold {
            border: 1.5px solid var(--brand-gold);
            color: #8b6a1f;
            background: transparent;
        }

        .btn-outline-gold:hover {
            background: var(--brand-gold);
            color: var(--brand-dark);
        }

        /* ── FORM CONTROLS ── */
        .form-control, .form-select {
            border: 1.5px solid #ddd6c8;
            border-radius: 8px;
            font-size: .9rem;
            padding: 9px 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--brand-gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,.15);
            outline: none;
        }

        .form-label {
            font-size: .85rem;
            font-weight: 500;
            color: #5a4e40;
            margin-bottom: 6px;
        }

        /* ── BADGES ── */
        .badge { font-size: .74rem; font-weight: 500; padding: .42em .75em; }

        /* ── ALERTS ── */
        .alert { border: none; border-radius: var(--radius); border-left: 4px solid; font-size: .9rem; }
        .alert-success { border-left-color: #198754; background: #f0faf4; color: #155724; }
        .alert-danger   { border-left-color: #dc3545; background: #fdf3f4; color: #721c24; }
        .alert-warning  { border-left-color: #ffc107; background: #fffdf0; color: #856404; }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #ede8df;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.7rem;
            margin: 0;
        }

        /* ── LOW STOCK BADGE ── */
        .low-stock-indicator {
            display: inline-block;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #dc3545;
            margin-right: 6px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .3; }
        }

        /* ── MOBILE ── */
        .menu-toggle { display: none; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .topbar { left: 0; }
            .main-content { margin-left: 0; padding: 16px; }
            .menu-toggle { display: block; }
            .topbar-title { font-size: 1rem; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-text">🍽️ RestauManager</div>
        <div class="logo-sub">Sistema de Gestión</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Principal</div>
        <a href="<?php echo e(route('dashboard')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-grid-1x2-fill"></i> Panel Principal
        </a>

        <div class="nav-label">Módulos</div>
        <a href="<?php echo e(route('inventory.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('inventory.*') ? 'active' : ''); ?>">
            <i class="bi bi-box-seam-fill"></i> Inventario
        </a>
        <a href="<?php echo e(route('reservations.index')); ?>"
           class="sidebar-link <?php echo e(request()->routeIs('reservations.*') ? 'active' : ''); ?>">
            <i class="bi bi-calendar-check-fill"></i> Reservas
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i> Cerrar Sesión
            </button>
        </form>
    </div>
</aside>

<!-- TOPBAR -->
<header class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="menu-toggle btn btn-sm btn-outline-secondary border-0" onclick="toggleSidebar()">
            <i class="bi bi-list fs-5"></i>
        </button>
        <span class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Panel Principal'); ?></span>
    </div>
    <div class="topbar-user">
        <div class="user-avatar"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></div>
        <div>
            <div class="user-name"><?php echo e(Auth::user()->name); ?></div>
            <div class="user-role"><?php echo e(Auth::user()->isAdmin() ? 'Administrador' : 'Usuario'); ?></div>
        </div>
    </div>
</header>

<!-- MAIN -->
<main class="main-content">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-x-circle-fill me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
    }
    // Auto-dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            if (a.classList.contains('alert-success')) {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
                bsAlert.close();
            }
        });
    }, 5000);
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\restauranager\resources\views/layouts/app.blade.php ENDPATH**/ ?>