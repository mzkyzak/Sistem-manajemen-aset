<?php $__env->startSection('content'); ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    :root { --primary-gradient: linear-gradient(135deg, #4f46e5, #7c3aed, #f472b6); }
    body { background-color: #0f172a; font-family: 'Inter', sans-serif; color: white; }

    .bg-glow {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;
        background: radial-gradient(circle at 10% 20%, rgba(79, 70, 229, 0.15) 0%, transparent 40%),
                    radial-gradient(circle at 90% 80%, rgba(244, 114, 182, 0.15) 0%, transparent 40%);
    }

    .table-card {
        position: relative;
        background: rgba(30, 41, 59, 0.7) !important;
        backdrop-filter: blur(12px);
        border-radius: 24px;
        z-index: 1;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 2px;
    }

    .table-card::before {
        content: ""; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
        background: conic-gradient(transparent, #4f46e5, #f472b6, #7c3aed, transparent);
        animation: rotateBorder 8s linear infinite; z-index: -2;
    }

    .table-card-inner {
        background: #1e293b;
        border-radius: 22px;
        padding: 20px;
    }

    @keyframes rotateBorder { 100% { transform: rotate(360deg); } }

    .table {
        color: white !important;
        margin-bottom: 0;
        background-color: transparent !important;
    }

    .table thead th {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.6);
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        background: transparent !important;
        padding: 15px;
    }

    .table tbody td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        background: transparent !important;
        color: white !important;
        padding: 15px;
    }

    .table-hover tbody tr:hover {
        background: rgba(255, 255, 255, 0.05) !important;
    }

    .btn-add {
        background: var(--primary-gradient); border: none; border-radius: 12px;
        padding: 10px 20px; font-weight: 700; color: white; transition: 0.3s;
    }

    .code-glow {
    color: #ffffff !important;
    text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);
    font-family: monospace;
    letter-spacing: 1px;
}

    .status-badge {
        padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;
    }

    .asset-name { color: #ffffff !important; font-weight: 600; }
    .asset-condition { color: rgba(255, 255, 255, 0.5) !important; font-size: 0.8rem; }
</style>

<div class="bg-glow"></div>

<div class="container py-5">
    <div class="mb-4 animate__animated animate__fadeInLeft">
        <a href="<?php echo e(route('home')); ?>" class="text-decoration-none text-white opacity-50 fw-bold small">
            <i class="bi bi-arrow-left me-2"></i> KEMBALI KE DASHBOARD
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-white mb-0">Manajemen Data Aset ✨</h2>
            <p class="text-white opacity-50">Kelola inventaris Anda dengan sistem canggih.</p>
        </div>
        <a href="<?php echo e(route('assets.create')); ?>" class="btn btn-add shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> TAMBAH ASET
        </a>
    </div>

    <div class="table-card animate__animated animate__fadeInUp">
        <div class="table-card-inner">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>KODE</th>
                            <th>NAMA ASET</th>
                            <th>LOKASI</th>
                            <th>STATUS</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-glow fw-bold"><?php echo e($asset->asset_code); ?></span></td>
                            <td>
                                <div class="asset-name"><?php echo e($asset->name); ?></div>
                                <div class="asset-condition">Kondisi: <?php echo e($asset->condition); ?></div>
                            </td>
                            <td class="text-white-50">
                                <i class="bi bi-geo-alt me-1"></i> <?php echo e($asset->location); ?>

                            </td>
                            <td>
                                <?php if($asset->status == 'Tersedia'): ?>
                                    <span class="status-badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">● Tersedia</span>
                                <?php else: ?>
                                    <span class="status-badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">● Dipinjam</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?php echo e(route('assets.show', $asset->id)); ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-white-50">Belum ada data aset terdaftar.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Tugas_laravel\resources\views/assets/index.blade.php ENDPATH**/ ?>