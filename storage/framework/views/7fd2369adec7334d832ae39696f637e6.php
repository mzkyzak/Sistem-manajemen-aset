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
            radial-gradient(circle at 10% 20%, rgba(79, 70, 229, 0.15) 0%, transparent 40%),
            radial-gradient(circle at 90% 80%, rgba(244, 114, 182, 0.15) 0%, transparent 40%);
        animation: meshGlow 10s ease-in-out infinite alternate;
    }

    @keyframes meshGlow {
        0% { transform: scale(1); }
        100% { transform: scale(1.1) rotate(2deg); }
    }

    .asset-card {
        position: relative;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(12px);
        border-radius: 24px;
        padding: 40px;
        z-index: 1;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .asset-card::before {
        content: "";
        position: absolute;
        top: -50%; left: -50%;
        width: 200%; height: 200%;
        background: conic-gradient(transparent, #4f46e5, #f472b6, #7c3aed, transparent);
        animation: rotateBorder 6s linear infinite;
        z-index: -2;
    }

    .asset-card::after {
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

    .label-custom {
        color: rgba(255, 255, 255, 0.9);
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 8px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control-custom, .form-select-custom {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        border-radius: 12px;
        padding: 12px 15px;
        transition: 0.3s;
    }

    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #f472b6 !important;
        box-shadow: 0 0 15px rgba(244, 114, 182, 0.2);
        outline: none;
    }


    .form-control-custom::placeholder {
        color: rgba(255, 255, 255, 0.5) !important;
        font-family: 'Inter', sans-serif;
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

    .btn-save {
        background: var(--primary-gradient);
        border: none;
        border-radius: 12px;
        padding: 15px;
        font-weight: 700;
        color: white;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        margin-top: 20px;
    }

    .btn-save:hover {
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
                    <i class="bi bi-arrow-left me-2"></i> KEMBALI KE MANAJEMEN DATA
                </a>
            </div>

            <div class="mb-4 animate__animated animate__fadeIn">
                <h2 class="fw-bold text-white mb-1">Tambah Aset Baru ✨</h2>
                <p class="text-white opacity-50 text-sm">Input data inventaris dengan akurasi tinggi ke dalam sistem.</p>
            </div>

            <div class="asset-card animate__animated animate__zoomIn">
                <form action="<?php echo e(route('assets.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="label-custom">Kode Aset</label>
                            <input type="text" name="asset_code" class="form-control form-control-custom" placeholder="Contoh: AST-001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-custom">Nama Aset</label>
                            <input type="text" name="name" class="form-control form-control-custom" placeholder="Nama perangkat/barang" required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-custom">Lokasi</label>
                            <input type="text" name="location" class="form-control form-control-custom" placeholder="Ruangan atau cabang" required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-custom">Kondisi</label>
                            <select name="condition" class="form-select form-select-custom">
                                <option value="Baik" class="bg-dark text-white">Baik</option>
                                <option value="Rusak" class="bg-dark text-white">Rusak</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="label-custom">Status</label>
                            <select name="status" class="form-select form-select-custom">
                                <option value="Tersedia" class="bg-dark text-white">Tersedia</option>
                                <option value="Dipinjam" class="bg-dark text-white">Dipinjam</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="label-custom">Tanggal Beli</label>
                            <input type="date" name="purchase_date" class="form-control form-control-custom">
                        </div>
                        <div class="col-12">
                            <label class="label-custom">Catatan Tambahan</label>
                            <textarea name="notes" class="form-control form-control-custom" rows="3" placeholder="Tambahkan rincian spesifikasi atau info lainnya..."></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-save w-100 shadow">
                        <i class="bi bi-cloud-arrow-up me-2"></i> Simpan Data Aset
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tugas_laravel\resources\views/assets/create.blade.php ENDPATH**/ ?>