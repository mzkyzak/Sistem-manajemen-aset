<?php $__env->startSection('content'); ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4f46e5, #7c3aed, #f472b6);
    }

    body {
        background-color: #0f172a;
        font-family: 'Inter', sans-serif;
        overflow-x: hidden;
    }

    .bg-glow {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: -1;
        background:
            radial-gradient(circle at 20% 30%, rgba(79, 70, 229, 0.15) 0%, transparent 40%),
            radial-gradient(circle at 80% 70%, rgba(244, 114, 182, 0.15) 0%, transparent 40%),
            radial-gradient(circle at 50% 50%, rgba(124, 58, 237, 0.1) 0%, transparent 50%);
        animation: meshGlow 10s ease-in-out infinite alternate;
    }

    @keyframes meshGlow {
        0% { transform: scale(1); }
        100% { transform: scale(1.1) rotate(2deg); }
    }


    .profile-card {
        position: relative;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        padding: 40px;
        z-index: 1;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .profile-card::before {
        content: "";
        position: absolute;
        top: -50%; left: -50%;
        width: 200%; height: 200%;
        background: conic-gradient(transparent, #4f46e5, #f472b6, #7c3aed, transparent);
        animation: rotateBorder 6s linear infinite;
        z-index: -2;
    }

    .profile-card::after {
        content: "";
        position: absolute;
        inset: 3px;
        background: #1e293b;
        border-radius: 21px;
        z-index: -1;
    }

    @keyframes rotateBorder {
        100% { transform: rotate(360deg); }
    }

    .form-control-custom {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        border-radius: 12px;
        padding: 12px 15px;
        transition: 0.3s;
    }

    .form-control-custom:focus {
        border-color: #f472b6 !important;
        box-shadow: 0 0 15px rgba(244, 114, 182, 0.2);
        background: rgba(255, 255, 255, 0.08) !important;
    }

    .input-group-text-custom {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.6);
        border-radius: 12px 0 0 12px;
    }

    .label-custom {
        color: rgba(255, 255, 255, 0.8);
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .btn-save {
        background: var(--primary-gradient);
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        letter-spacing: 1px;
        color: white;
        transition: 0.3s;
    }

    .btn-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
        color: white;
    }

    .icon-box-header {
        width: 50px; height: 50px;
        background: var(--primary-gradient);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

.form-control-custom::placeholder {
    color: rgba(255, 255, 255, 0.8) !important;
    font-family: 'Inter', sans-serif;
    opacity: 1;
}

.form-control-custom::-moz-placeholder {
    color: rgba(255, 255, 255, 0.8) !important;
}

.form-control-custom::-webkit-input-placeholder {
    color: rgba(255, 255, 255, 0.8) !important;
}
</style>

<div class="bg-glow"></div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="d-flex align-items-center mb-4 animate__animated animate__fadeIn">
                <div class="icon-box-header me-3 shadow">
                    <i class="bi bi-person-gear"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-white mb-0">Pengaturan Profil</h3>
                    <p class="text-white opacity-50 small mb-0">Kelola identitas dan keamanan akun futuristik Anda.</p>
                </div>
            </div>

            <div class="profile-card animate__animated animate__zoomIn">
                <?php if(session('status')): ?>
                    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4" style="border-radius: 12px;">
                        <i class="bi bi-check-circle me-2"></i> <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('profile.update')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="mb-4">
                        <label class="label-custom">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text-custom border-end-0"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control form-control-custom <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('name', Auth::user()->name)); ?>" required>
                        </div>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger mt-1 d-block"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label class="label-custom">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text-custom border-end-0"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control form-control-custom opacity-50" value="<?php echo e(Auth::user()->email); ?>" disabled>
                        </div>
                        <small class="text-white opacity-25 mt-1 d-block italic text-end">Email terverifikasi & tidak dapat diubah.</small>
                    </div>

                    <hr class="my-4" style="border-color: rgba(255,255,255,0.1)">

                   <div class="mb-4">
                      <label class="label-custom">Password Baru <span class="fw-normal opacity-50">(Opsional)</span></label>
                        <div class="input-group">
                           <span class="input-group-text-custom border-end-0"><i class="bi bi-lock"></i></span>
                           <input type="password" name="password" class="form-control form-control-custom" placeholder="Biarkan kosong jika tetap">
                     </div>
                           <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger mt-1 d-block"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                     </div>

                    <div class="mb-4">
                 <label class="label-custom">Konfirmasi Password Baru</label>
                  <div class="input-group">
                <span class="input-group-text-custom border-end-0"><i class="bi bi-shield-check"></i></span>
               <input type="password" name="password_confirmation" class="form-control form-control-custom" placeholder="Ulangi password baru">
             </div>
           </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-save text-uppercase">
                            Simpan Perubahan
                        </button>
                        <a href="<?php echo e(route('home')); ?>" class="text-center text-white opacity-50 text-decoration-none small fw-bold hover-opacity-100">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tugas_laravel\resources\views/profile/index.blade.php ENDPATH**/ ?>