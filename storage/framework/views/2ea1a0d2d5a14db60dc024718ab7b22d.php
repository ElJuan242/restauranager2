<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RestauManager – Iniciar Sesión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-dark:  #1a1208;
            --brand-gold:  #c9a84c;
            --brand-cream: #fdf6e3;
        }

        body {
            min-height: 100vh;
            background: var(--brand-dark);
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Fondo decorativo */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 40%, rgba(201,168,76,.12) 0%, transparent 60%),
                radial-gradient(ellipse 60% 80% at 80% 70%, rgba(201,168,76,.08) 0%, transparent 60%);
        }

        .pattern {
            position: absolute;
            inset: 0;
            opacity: .04;
            background-image:
                repeating-linear-gradient(45deg, #c9a84c 0, #c9a84c 1px, transparent 0, transparent 50%);
            background-size: 20px 20px;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 48px 44px;
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 1;
            box-shadow: 0 24px 80px rgba(0,0,0,.4);
        }

        .login-brand {
            text-align: center;
            margin-bottom: 36px;
        }

        .login-brand .logo-icon {
            font-size: 2.8rem;
            margin-bottom: 12px;
        }

        .login-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--brand-dark);
            margin: 0;
        }

        .login-brand p {
            font-size: .82rem;
            color: #9b8e7a;
            margin: 6px 0 0;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .form-label {
            font-size: .83rem;
            font-weight: 600;
            color: #5a4e40;
            letter-spacing: .02em;
        }

        .form-control {
            border: 1.5px solid #ddd6c8;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: .95rem;
            transition: all .2s;
        }

        .form-control:focus {
            border-color: var(--brand-gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,.15);
        }

        .input-group .btn {
            border: 1.5px solid #ddd6c8;
            border-left: none;
            border-radius: 0 10px 10px 0;
            background: #f9f5ee;
            color: #9b8e7a;
        }

        .input-group .form-control { border-radius: 10px 0 0 10px; }

        .btn-login {
            background: linear-gradient(135deg, var(--brand-gold), #a8862f);
            border: none;
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            padding: 13px;
            border-radius: 10px;
            width: 100%;
            letter-spacing: .04em;
            transition: all .2s;
            margin-top: 8px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #b8942f, #8b6a1f);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(201,168,76,.35);
        }

        .demo-box {
            background: #fdf9f2;
            border: 1px solid #ede8df;
            border-radius: 10px;
            padding: 14px 16px;
            margin-top: 20px;
            font-size: .82rem;
        }

        .demo-box .demo-title {
            font-weight: 700;
            color: var(--brand-dark);
            margin-bottom: 8px;
        }

        .demo-box .demo-row {
            display: flex;
            justify-content: space-between;
            padding: 3px 0;
            color: #6b5e4e;
        }

        .demo-box .demo-value {
            font-family: monospace;
            background: #ede8df;
            border-radius: 4px;
            padding: 1px 6px;
            font-size: .8rem;
        }

        .alert { border: none; border-left: 4px solid #dc3545; background: #fdf3f4; font-size: .88rem; border-radius: 10px; }

        .divider {
            text-align: center;
            position: relative;
            margin: 20px 0 16px;
            font-size: .78rem;
            color: #c0b9ae;
        }

        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 38%;
            height: 1px;
            background: #ede8df;
        }

        .divider::before { left: 0; }
        .divider::after  { right: 0; }
    </style>
</head>
<body>
<div class="pattern"></div>

<div class="login-card">
    <div class="login-brand">
        <div class="logo-icon">🍽️</div>
        <h1>RestauManager</h1>
        <p>Sistema de Gestión de Restaurante</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <div class="alert alert-success mb-4" role="alert">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login.post')); ?>">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label for="email" class="form-label">Correo Electrónico</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 rounded-start" style="border:1.5px solid #ddd6c8; border-right:none;">
                    <i class="bi bi-envelope text-muted"></i>
                </span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control border-start-0 rounded-end <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    style="border-left:none; border-radius:0 10px 10px 0 !important;"
                    placeholder="correo@ejemplo.com"
                    value="<?php echo e(old('email')); ?>"
                    autocomplete="email"
                    autofocus
                >
            </div>
        </div>

        <div class="mb-2">
            <label for="password" class="form-label">Contraseña</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 rounded-start" style="border:1.5px solid #ddd6c8; border-right:none;">
                    <i class="bi bi-lock text-muted"></i>
                </span>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control border-start-0"
                    style="border-left:none; border-radius:0 !important; border-right:none;"
                    placeholder="••••••••"
                    autocomplete="current-password"
                >
                <button class="btn" type="button" id="togglePass" onclick="togglePassword()" style="border:1.5px solid #ddd6c8; border-left:none; border-radius:0 10px 10px 0; background:#f9f5ee;">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4 mt-3">
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted" for="remember" style="font-size:.85rem;">
                    Recordarme
                </label>
            </div>
        </div>

        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
        </button>
    </form>

    <div class="divider">Credenciales de prueba</div>

    <div class="demo-box">
        <div class="demo-title"><i class="bi bi-person-badge me-1"></i>Administrador</div>
        <div class="demo-row">
            <span>Email:</span>
            <span class="demo-value">admin@restauranager.com</span>
        </div>
        <div class="demo-row">
            <span>Contraseña:</span>
            <span class="demo-value">admin123</span>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\restauranager\resources\views/auth/login.blade.php ENDPATH**/ ?>