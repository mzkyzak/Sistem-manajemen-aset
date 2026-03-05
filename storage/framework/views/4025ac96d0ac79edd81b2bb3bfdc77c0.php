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

    /* Background Glow */
    .bg-glow {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: -1;
        background:
            radial-gradient(circle at 15% 15%, rgba(124, 58, 237, 0.15) 0%, transparent 40%),
            radial-gradient(circle at 85% 85%, rgba(244, 114, 182, 0.15) 0%, transparent 40%);
        animation: meshGlow 10s ease-in-out infinite alternate;
    }

    @keyframes meshGlow {
        0% { transform: scale(1); }
        100% { transform: scale(1.1) rotate(2deg); }
    }

    /* Card Futuristik dengan Border Berputar */
    .edit-card {
        position: relative;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(12px);
        border-radius: 24px;
        padding: 40px;
        z-index: 1;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .edit-card::before {
        content: "";
        position: absolute;
        top: -50%; left: -50%;
        width: 200%; height: 200%;
        background: conic-gradient(transparent, #4f46e5, #f472b6, #7c3aed, transparent);
        animation: rotateBorder 6s linear infinite;
        z-index: -2;
    }

    .edit-card::after {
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

    /* Style Label & Input */
    .label-custom {
        color: rgba(255, 255, 255, 0.9);
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 8px;
        display: block;
    }

    .form-control-custom, .form-select-custom {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        border-radius: 12px;
        padding: 12px;
        transition: 0.3s;
    }
  
    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #f472b6 !important;
        box-shadow: 0 0 15px rgba(244, 114, 182, 0.2);
        outline: none;
    }

     .form-select-custom {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='white' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
    background-repeat: no-repeat !important;
    background-position: right 1rem center !important; 
    background-size: 12px !important; 
    padding-right: 2.5rem !important; 
    appearance: none; 
    -webkit-appearance: none;
    -moz-appearance: none;
}

    .btn-update {
        background: var(--primary-gradient);
        border: none;
        border-radius: 12px;
        padding: 15px;
        font-weight: 700;
        color: white;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
    }

    .btn-update:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(124, 58, 237, 0.4);
        color: white;
    }
</style>

<div class="bg-glow"></div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-10">
            
            <div class="mb-4 animate__animated animate__fadeInLeft">
                <a href="<?php echo e(route('assets.index')); ?>" class="text-decoration-none text-white opacity-75 fw-bold small">
                    <i class="bi bi-arrow-left me-2"></i> KEMBALI KE DAFTAR ASET
                </a>
            </div>

            <div class="mb-4 animate__animated animate__fadeIn">
                <h2 class="fw-bold text-white mb-1">Edit Data Aset 🛠️</h2>
                <p class="text-white opacity-50">Perbarui informasi aset inventaris Anda secara real-time.</p>
            </div>

            <div class="edit-card animate__animated animate__zoomIn">
                <form action="<?php echo e(route('assets.update', $asset->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="label-custom">KODE ASET</label>
                            <input type="text" name="asset_code" class="form-control form-control-custom" value="<?php echo e($asset->asset_code); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-custom">NAMA ASET</label>
                            <input type="text" name="name" class="form-control form-control-custom" value="<?php echo e($asset->name); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-custom">LOKASI</label>
                            <input type="text" name="location" class="form-control form-control-custom" value="<?php echo e($asset->location); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-custom">KONDISI</label>
                            <select name="condition" class="form-select form-select-custom">
                               <option value="Baik" <?php echo e($asset->condition == 'Baik' ? 'selected' : ''); ?> class="bg-white text-dark">Baik</option>
                                <option value="Rusak" <?php echo e($asset->condition == 'Rusak' ? 'selected' : ''); ?> class="bg-white text-dark">Rusak</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="label-custom">STATUS</label>
                            <select name="status" class="form-select form-select-custom">
                                <option value="Tersedia" <?php echo e($asset->status == 'Tersedia' ? 'selected' : ''); ?> class="bg-dark">Tersedia</option>
                                <option value="Dipinjam" <?php echo e($asset->status == 'Dipinjam' ? 'selected' : ''); ?> class="bg-dark">Dipinjam</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="label-custom">CATATAN</label>
                            <textarea name="notes" class="form-control form-control-custom" rows="3"><?php echo e($asset->notes); ?></textarea>
                        </div>
                    </div>

                    <div class="mt-5">
                        <button type="submit" class="btn btn-update w-100 shadow">
                            <i class="bi bi-check-circle me-2"></i> SIMPAN PERUBAHAN
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tugas_laravel\resources\views/assets/edit.blade.php ENDPATH**/ ?>