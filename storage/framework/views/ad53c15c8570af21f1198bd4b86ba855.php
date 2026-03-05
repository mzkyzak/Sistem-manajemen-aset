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
            radial-gradient(circle at 50% 10%, rgba(79, 70, 229, 0.15) 0%, transparent 40%),
            radial-gradient(circle at 50% 90%, rgba(244, 114, 182, 0.1) 0%, transparent 40%);
        animation: meshGlow 10s ease-in-out infinite alternate;
    }

    @keyframes meshGlow {
        0% { transform: scale(1); }
        100% { transform: scale(1.1) rotate(2deg); }
    }

    .detail-card {
        position: relative;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(12px);
        border-radius: 24px;
        padding: 40px;
        z-index: 1;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .detail-card::before {
        content: "";
        position: absolute;
        top: -50%; left: -50%;
        width: 200%; height: 200%;
        background: conic-gradient(transparent, #4f46e5, #f472b6, #7c3aed, transparent);
        animation: rotateBorder 6s linear infinite;
        z-index: -2;
    }

    .detail-card::after {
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

    .label-detail {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .value-detail {
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        display: block;
    }

    .asset-code-glow {
        color: #f472b6;
        text-shadow: 0 0 10px rgba(244, 114, 182, 0.5);
        font-family: 'Courier New', Courier, monospace;
        letter-spacing: 2px;
    }

    .notes-box {
        background: rgba(255, 255, 255, 0.03);
        border-left: 4px solid #7c3aed;
        padding: 20px;
        border-radius: 12px;
        color: rgba(255, 255, 255, 0.8);
        font-style: italic;
    }

    .btn-action-detail {
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 700;
        transition: 0.3s;
    }
</style>

<div class="bg-glow"></div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            
            <div class="mb-4 animate__animated animate__fadeInLeft">
                <a href="<?php echo e(route('assets.index')); ?>" class="text-decoration-none text-white opacity-75 fw-bold small uppercase">
                    <i class="bi bi-arrow-left me-2"></i> KEMBALI KE DAFTAR ASET
                </a>
            </div>

            <div class="mb-4 animate__animated animate__fadeIn">
                <h2 class="fw-bold text-white mb-1">Informasi Aset ✨</h2>
                <p class="text-white opacity-50">Data lengkap inventaris yang terdaftar di sistem.</p>
            </div>

            <div class="detail-card animate__animated animate__zoomIn">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="label-detail">Kode Aset</label>
                        <span class="value-detail asset-code-glow fs-4"><?php echo e($asset->asset_code); ?></span>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <label class="label-detail">Status Saat Ini</label>
                        <div>
                            <span class="badge <?php echo e($asset->status == 'Tersedia' ? 'bg-success' : 'bg-warning'); ?> px-3 py-2 rounded-pill">
                                <?php echo e($asset->status); ?>

                            </span>
                        </div>
                    </div>

                    <div class="col-12">
                        <hr style="border-color: rgba(255,255,255,0.1)">
                    </div>

                    <div class="col-md-6">
                        <label class="label-detail">Nama Barang</label>
                        <span class="value-detail"><?php echo e($asset->name); ?></span>
                    </div>
                    <div class="col-md-6">
                        <label class="label-detail">Lokasi Penyimpanan</label>
                        <span class="value-detail"><i class="bi bi-geo-alt me-2 text-info"></i><?php echo e($asset->location); ?></span>
                    </div>

                    <div class="col-md-6">
                        <label class="label-detail">Kondisi</label>
                        <div>
                            <span class="badge bg-light text-dark fw-bold"><?php echo e($asset->condition); ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="label-detail">Tanggal Pembelian</label>
                        <span class="value-detail"><i class="bi bi-calendar3 me-2 text-warning"></i><?php echo e($asset->purchase_date ?? '-'); ?></span>
                    </div>

                    <div class="col-12 mt-4">
                        <label class="label-detail">Catatan Tambahan</label>
                        <div class="notes-box">
                            "<?php echo e($asset->notes ?? 'Tidak ada catatan tambahan untuk aset ini.'); ?>"
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 d-flex gap-2 border-top border-secondary border-opacity-25">
                    <a href="<?php echo e(route('assets.edit', $asset)); ?>" class="btn btn-primary btn-action-detail shadow-sm" style="background: var(--primary-gradient); border: none;">
                        <i class="bi bi-pencil-square me-2"></i> Edit Data
                    </a>
                    
                    <form action="<?php echo e(route('assets.destroy', $asset)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-outline-danger btn-action-detail" onclick="return confirm('Apakah Anda yakin ingin menghapus data aset ini?')">
                            <i class="bi bi-trash me-2"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tugas_laravel\resources\views/assets/show.blade.php ENDPATH**/ ?>