<?php $__env->startSection('title', 'Masuk ke Akun - WaspadaID'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card card-modern p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white rounded-4 d-inline-flex p-3 mb-2">
                        <i class="bi bi-shield-lock-fill fs-3"></i>
                    </div>
                    <h3 class="fw-bold">Masuk ke WaspadaID</h3>
                    <p class="text-muted small">Akses Area Pelapor, Admin, atau Super Admin</p>
                </div>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger rounded-3 small"><?php echo e(session('error')); ?></div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="alert alert-success rounded-3 small"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                <?php if(session('lockout_seconds')): ?>
                    <div class="alert alert-warning border-warning rounded-3 text-center" id="lockoutBox">
                        <i class="bi bi-alarm-fill fs-4 text-danger d-block mb-1"></i>
                        <strong>Akses Login Terkunci Sementara!</strong>
                        <p class="small mb-1">Salah memasukkan kata sandi 3 kali. Silakan tunggu:</p>
                        <div class="fs-4 fw-bold text-danger font-monospace" id="countdownTimer">05:00</div>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('login.post')); ?>" method="POST" id="loginForm">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control form-control-lg <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="nama@email.com" required autofocus>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi</label>
                        <div class="input-group input-group-lg">
                            <input type="password" name="password" id="passwordInput" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="••••••••" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback d-block"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <?php if (isset($component)) { $__componentOriginal471e1b5e8104dbe0ad412067908a0fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal471e1b5e8104dbe0ad412067908a0fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.captcha-card','data' => ['question' => $captchaQuestion ?? '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('captcha-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['question' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($captchaQuestion ?? '')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal471e1b5e8104dbe0ad412067908a0fb9)): ?>
<?php $attributes = $__attributesOriginal471e1b5e8104dbe0ad412067908a0fb9; ?>
<?php unset($__attributesOriginal471e1b5e8104dbe0ad412067908a0fb9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal471e1b5e8104dbe0ad412067908a0fb9)): ?>
<?php $component = $__componentOriginal471e1b5e8104dbe0ad412067908a0fb9; ?>
<?php unset($__componentOriginal471e1b5e8104dbe0ad412067908a0fb9); ?>
<?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                        <small class="text-muted">Maks. 3x percobaan salah</small>
                    </div>

                    <button type="submit" id="btnSubmitLogin" class="btn btn-primary-gradient btn-lg w-100 rounded-3 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 small">
                    Belum punya akun pelapor? <a href="<?php echo e(route('register')); ?>" class="fw-bold text-decoration-none">Daftar di sini</a>
                </div>

                
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('passwordInput');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });

    <?php if(session('lockout_seconds')): ?>
    let seconds = <?php echo e((int) session('lockout_seconds')); ?>;
    const timerEl = document.getElementById('countdownTimer');
    const btnSubmit = document.getElementById('btnSubmitLogin');
    btnSubmit.disabled = true;

    const interval = setInterval(() => {
        if (seconds <= 0) {
            clearInterval(interval);
            timerEl.textContent = "00:00 (Silakan coba lagi)";
            btnSubmit.disabled = false;
            return;
        }
        const mins = String(Math.floor(seconds / 60)).padStart(2, '0');
        const secs = String(seconds % 60).padStart(2, '0');
        timerEl.textContent = `${mins}:${secs}`;
        seconds--;
    }, 1000);
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem_pelaporan_penipuan\resources\views/auth/login.blade.php ENDPATH**/ ?>