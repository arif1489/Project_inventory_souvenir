<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2 fw-bold text-dark w-100">Dashboard</h1>
</div>

<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <h4>Total Keseluruhan Stok</h4>
            <h2><?= number_format($total_barang, 0, ',', '.') ?></h2>
            <i class="fas fa-cubes stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
            <h4>Total Varian Stok</h4>
            <h2><?= count($barang) ?></h2>
            <i class="fas fa-boxes stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('permintaan') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <h4>Permintaan Disetujui</h4>
                <h2><?= number_format($permintaan_disetujui_karyawan, 0, ',', '.') ?></h2>
                <i class="fas fa-clipboard-check stat-icon"></i>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('permintaan') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #facc15 0%, #eab308 100%);">
                <h4>Permintaan Menunggu</h4>
                <h2><?= number_format($permintaan_menunggu_karyawan, 0, ',', '.') ?></h2>
                <i class="fas fa-clock stat-icon"></i>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('permintaan') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                <h4>Total Qty Diminta</h4>
                <h2><?= number_format($total_qty_permintaan_karyawan, 0, ',', '.') ?></h2>
                <i class="fas fa-clipboard-list stat-icon"></i>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('permintaan') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);">
                <h4>Permintaan Ditolak</h4>
                <h2><?= number_format($permintaan_ditolak_karyawan, 0, ',', '.') ?></h2>
                <i class="fas fa-times-circle stat-icon"></i>
            </div>
        </a>
    </div>
</div>

<!-- Histori Permintaan Terbaru -->
<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><i class="fas fa-history text-primary me-2"></i>Histori Permintaan Barang Terbaru</h5>
                        <small class="text-muted">Total: <?= $total_permintaan_karyawan ?> permintaan diajukan</small>
                    </div>
                    <a href="<?= base_url('permintaan') ?>" class="btn btn-primary btn-sm btn-custom">
                        <i class="fas fa-arrow-right me-1"></i> Lihat Semua
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recent_permintaan_karyawan)): foreach($recent_permintaan_karyawan as $rp): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($rp['tanggal_request'])) ?></td>
                                <td class="fw-semibold text-primary"><?= htmlspecialchars($rp['nama_barang'] ?? $rp['id_barang']) ?></td>
                                <td><strong><?= $rp['jumlah_permintaan'] ?></strong> <?= htmlspecialchars($rp['satuan'] ?? 'pcs') ?></td>
                                <td>
                                    <?php if($rp['status'] == 'Menunggu'): ?>
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    <?php elseif($rp['status'] == 'Disetujui'): ?>
                                        <span class="badge bg-success">Disetujui</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="text-muted"><small><?= htmlspecialchars($rp['keterangan'] ?: '-') ?></small></span></td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas permintaan barang</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
