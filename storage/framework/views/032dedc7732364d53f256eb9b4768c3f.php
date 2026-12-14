

<?php $__env->startSection('titulo', 'Iniciar sesión - Distribuidora Tomás Lancheros'); ?>

<?php $__env->startSection('contenido'); ?>
<section class="login-contenedor">
    <div class="login-tarjeta">
        <div class="login-encabezado">
            <div class="logo">TL</div>
            <span class="categoria">Acceso administrativo</span>
            <h1>Bienvenido</h1>
            <p>Ingresa tus credenciales para continuar al panel.</p>
        </div>

        <form method="POST" action="<?php echo e(route('login.authenticate')); ?>" class="login-formulario">
            <?php echo csrf_field(); ?>

            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>"
                   autocomplete="username" required autofocus>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="login-error"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password"
                   autocomplete="current-password" required>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="login-error"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <label class="login-recordar" for="remember">
                <input id="remember" type="checkbox" name="remember" value="1">
                Mantener la sesión iniciada
            </label>

            <button type="submit" class="btn login-boton">Iniciar sesión</button>
        </form>

        <a class="login-volver" href="<?php echo e(route('register')); ?>">¿No tienes cuenta? Regístrate</a>
        <a class="login-volver" href="<?php echo e(route('inicio')); ?>">Volver al catálogo</a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\DistribuidoraTomasLancheros\resources\views/auth/login.blade.php ENDPATH**/ ?>