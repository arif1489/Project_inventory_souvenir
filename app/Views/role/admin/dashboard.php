<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2 fw-bold text-dark w-100">Dashboard</h1>
</div>

<!-- Formula Perhitungan Stok Bulan -->
<h5 class="fw-bold mb-3 text-dark"><i class="fas fa-calculator text-primary me-2"></i>Perhitungan Stok Bulan <?= $nama_bulan ?></h5>
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #64748b 0%, #475569 100%);">
            <h4>Stok Awal (<?= $nama_bulan ?>)</h4>
            <h2><?= number_format($stok_awal_bulan, 0, ',', '.') ?></h2>
            <i class="fas fa-box-open stat-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('barang_masuk') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <h4>+ Barang Masuk (<?= $nama_bulan ?>)</h4>
                <h2><?= number_format($barang_masuk_bulan, 0, ',', '.') ?></h2>
                <i class="fas fa-plus-circle stat-icon"></i>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('barang_keluar') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #facc15 0%, #eab308 100%);">
                <h4>- Barang Keluar (<?= $nama_bulan ?>)</h4>
                <h2><?= number_format($barang_keluar_bulan, 0, ',', '.') ?></h2>
                <i class="fas fa-minus-circle stat-icon"></i>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('barang') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);">
                <h4>= Stok Tersedia (<?= $nama_bulan ?>)</h4>
                <h2><?= number_format($stok_tersedia_bulan, 0, ',', '.') ?></h2>
                <i class="fas fa-warehouse stat-icon"></i>
            </div>
        </a>
    </div>
</div>

<!-- Informasi & Statistik Lainnya -->
<h5 class="fw-bold mb-3 text-dark"><i class="fas fa-chart-pie text-primary me-2"></i>Informasi & Statistik Lainnya</h5>
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('barang') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                <h4>Total Varian Stok</h4>
                <h2><?= count($barang) ?></h2>
                <i class="fas fa-boxes stat-icon"></i>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('barang') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);">
                <h4>Stok Aman</h4>
                <h2><?= count(array_filter($barang, function($b) { return $b['jumlah_stok'] > 10; })) ?></h2>
                <i class="fas fa-check-circle stat-icon"></i>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('barang?filter=menipis') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <h4>Stok Menipis</h4>
                <h2><?= $stok_stats['menipis'] ?></h2>
                <i class="fas fa-exclamation-triangle stat-icon"></i>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="<?= base_url('permintaan') ?>" class="text-decoration-none">
            <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                <h4>Permintaan Barang</h4>
                <h2><?= number_format($permintaan_menunggu, 0, ',', '.') ?></h2>
                <i class="fas fa-clipboard-list stat-icon"></i>
            </div>
        </a>
    </div>
</div>

<!-- Aktivitas Terbaru -->
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title mb-4">Aktivitas Barang Masuk Terakhir</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Tanggal</th><th>Nama Barang</th><th>Jumlah</th></tr></thead>
                        <tbody>
                            <?php if(!empty($recent_masuk)): ?>
                                <?php foreach($recent_masuk as $rm): ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($rm['tgl_masuk'])) ?></td>
                                    <td class="fw-semibold text-primary"><?= $rm['nama_barang'] ?></td>
                                    <td><span class="badge bg-success">+ <?= $rm['jumlah_masuk'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center text-muted">Belum ada aktivitas</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title mb-4">Aktivitas Barang Keluar Terakhir</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Tanggal</th><th>Nama Barang</th><th>Jumlah</th></tr></thead>
                        <tbody>
                            <?php if(!empty($recent_keluar)): ?>
                                <?php foreach($recent_keluar as $rk): ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($rk['tgl_keluar'])) ?></td>
                                    <td class="fw-semibold text-primary"><?= $rk['nama_barang'] ?></td>
                                    <td><span class="badge bg-warning"><?= $rk['jumlah_keluar'] ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center text-muted">Belum ada aktivitas</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Distribusi Stok -->
<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><i class="fas fa-chart-bar text-success me-2"></i>Distribusi Stok Barang</h5>
                        <small class="text-muted">Total: <?= $stok_stats['total'] ?> varian produk</small>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <span class="badge" style="background:#ffc107;color:#000;font-size:0.8rem;padding:6px 12px;">Menipis: <strong><?= $stok_stats['menipis'] ?></strong> &mdash; <?= $stok_stats['perc_menipis'] ?>%</span>
                        <span class="badge" style="background:#28a745;color:#fff;font-size:0.8rem;padding:6px 12px;">Aman: <strong><?= $stok_stats['aman'] ?></strong> &mdash; <?= $stok_stats['perc_aman'] ?>%</span>
                    </div>
                </div>
                <div style="position:relative;height:300px;"><canvas id="stokDistribusiChart"></canvas></div>
                <small class="text-muted d-block mt-2 text-center"><i class="fas fa-hand-pointer me-1"></i>Klik pada batang grafik untuk melihat daftar barang</small>
            </div>
        </div>
    </div>
</div>

<!-- Modal daftar barang berdasarkan status -->
<div class="modal fade" id="stokStatusAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-list text-primary me-2"></i>Daftar Barang - <span id="statusAdminTitle"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Status</th></tr>
                        </thead>
                        <tbody id="statusAdminTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary w-100 rounded-3 py-2 fw-semibold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function() {
    const ctxDistribusi = document.getElementById('stokDistribusiChart');
    if (!ctxDistribusi) return;

    const distribusiChart = new Chart(ctxDistribusi, {
        type: 'bar',
        data: {
            labels: ['Menipis', 'Aman'],
            datasets: [{ label: 'Jumlah SKU', data: [<?= $stok_stats['menipis'] ?>, <?= $stok_stats['aman'] ?>], backgroundColor: ['#ffc107', '#28a745'], borderRadius: 8, borderSkipped: false }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Distribusi Stok Barang (Total: <?= $stok_stats['total'] ?>)', font: { size: 15, weight: 'bold' }, padding: { bottom: 15 } },
                tooltip: { backgroundColor: '#1e293b', padding: 12, cornerRadius: 8,
                    callbacks: { label: function(ctx) { const t = <?= $stok_stats['total'] ?>; const p = t ? ((ctx.parsed.y/t)*100).toFixed(1) : 0; return ' '+ctx.label+': '+ctx.parsed.y+' SKU ('+p+'%)'; } }
                }
            },
            scales: { x: { grid: { display: false } }, y: { beginAtZero: true } },
            onClick: function(e, els) {
                if (!els.length) return;
                const statuses = ['menipis', 'aman'];
                const statusNames = ['Menipis (Kuning)', 'Aman (Hijau)'];
                const status = statuses[els[0].index];
                const barangByStatus = { menipis: <?= json_encode($barang_by_status['menipis']) ?>, aman: <?= json_encode($barang_by_status['aman']) ?> };
                const barang = barangByStatus[status] || [];
                const tbody = document.getElementById('statusAdminTableBody');
                tbody.innerHTML = '';
                if (barang.length > 0) {
                    barang.forEach(function(item) {
                        const s = item.jumlah_stok <= 0 ? '<span class="badge bg-danger">Kosong</span>' : (item.jumlah_stok <= 10 ? '<span class="badge bg-warning text-dark">Menipis</span>' : '<span class="badge bg-success">Aman</span>');
                        tbody.innerHTML += '<tr><td><small class="text-muted">'+(item.kode_produk||'-')+'</small></td><td><strong>'+(item.nama_barang||'-')+'</strong></td><td>'+(item.nama_kategori||'-')+'</td><td><strong>'+item.jumlah_stok+' '+(item.satuan||'pcs')+'</strong></td><td>'+s+'</td></tr>';
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Tidak ada barang</td></tr>';
                }
                document.getElementById('statusAdminTitle').textContent = statusNames[els[0].index];
                new bootstrap.Modal(document.getElementById('stokStatusAdminModal')).show();
            }
        }
    });
})();
</script>
<?= $this->endSection() ?>
