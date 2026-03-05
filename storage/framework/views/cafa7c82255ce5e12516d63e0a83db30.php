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


    .welcome-hero {
        position: relative;
        border-radius: 24px;
        padding: 50px 40px;
        z-index: 1;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .welcome-hero::before {
        content: "";
        position: absolute;
        top: -50%; left: -50%;
        width: 200%; height: 200%;
        background: conic-gradient(transparent, #4f46e5, #f472b6, #7c3aed, transparent);
        animation: rotateBorder 6s linear infinite;
        z-index: -2;
    }

    .welcome-hero::after {
        content: "";
        position: absolute;
        inset: 4px;
        background: #1e293b;
        border-radius: 25px;
        z-index: -1;
    }

    @keyframes rotateBorder {
        100% { transform: rotate(360deg); }
    }

    .card-custom {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        color: white;
        height: 100%;
        backdrop-filter: blur(5px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .card-custom:hover {
        transform: translateY(-12px);
        background: rgba(255, 255, 255, 0.08);
        border-color: #f472b6;
        box-shadow: 0 0 30px rgba(124, 58, 237, 0.3);
    }

    .icon-box {
        width: 55px; height: 55px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 1.2rem;
        background: rgba(255, 255, 255, 0.1);
        transition: 0.3s;
    }

    .card-custom:hover .icon-box {
        background: var(--primary-gradient);
        color: white;
        transform: scale(1.1) rotate(5deg);
    }

    .btn-action {
        border-radius: 12px;
        padding: 10px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        transition: 0.3s;
        border: 1px solid rgba(255,255,255,0.1);
        color: white;
        background: rgba(255,255,255,0.05);
        text-decoration: none;
        text-align: center;
    }

    .btn-action:hover {
        background: var(--primary-gradient);
        border-color: transparent;
        color: white;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
</style>

<div class="bg-glow"></div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11"> <div class="welcome-hero shadow-lg animate__animated animate__fadeIn">
                <div class="row align-items-center position-relative">
                    <div class="col-md-8 text-center text-md-start">
                        <h1 class="display-5 fw-bold mb-3 text-white animate__animated animate__lightSpeedInLeft">
                            Hello, <?php echo e(Auth::user()->name); ?>! ✨
                        </h1>
                        <p class="fs-6 text-white opacity-75 animate__animated animate__fadeInUp animate__delay-1s">
                            Sistem manajemen aset cerdas dengan tampilan futuristik untuk produktivitas maksimal.
                        </p>
                    </div>
                    <div class="col-md-4 text-center d-none d-md-block">
                        <div class="animate__animated animate__pulse animate__infinite">
                            <i class="bi bi-cpu text-white" style="font-size: 70px; filter: drop-shadow(0 0 15px #4f46e5);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-4 col-sm-6">
                    <div class="card card-custom p-4 animate__animated animate__fadeInUp animate__delay-1s">
                        <div>
                            <div class="icon-box"><i class="bi bi-shield-lock"></i></div>
                            <h5 class="fw-bold">Keamanan Akun</h5>
                            <p class="text-light opacity-50 small mb-4">Kalian Bisa mengamankan akun anda, bisa mengubah kata sandi dan Username Sesukaan anda.</p>
                        </div>
                        <a href="<?php echo e(route('profile.index')); ?>" class="btn btn-action">Buka Profil</a>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="card card-custom p-4 animate__animated animate__fadeInUp animate__delay-2s">
                        <div>
                            <div class="icon-box text-warning"><i class="bi bi-box-seam"></i></div>
                            <h5 class="fw-bold">Pusat Data Aset</h5>
                            <p class="text-light opacity-50 small mb-4">Halaman data aset ini untuk menambahkan, melihat, dan memperbarui data aset secara terstruktur dan terdokumentasi dengan rapi.</p>
                        </div>
                        <a href="<?php echo e(route('assets.index')); ?>" class="btn btn-action text-warning">Kelola Data</a>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="card card-custom p-4 animate__animated animate__fadeInUp animate__delay-3s">
                        <div>
                            <div class="icon-box text-danger"><i class="bi bi-power"></i></div>
                            <h5 class="fw-bold">Selesai Sesi</h5>
                            <p class="text-light opacity-50 small mb-4">Keluar Akun ini untuk sistem dengan aman untuk melindungi data perusahaan.</p>
                        </div>
                        <a href="#" class="btn btn-action text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log Out</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
    <?php echo csrf_field(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tugas_laravel\resources\views/home.blade.php ENDPATH**/ ?>