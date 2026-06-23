<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h3 fw-bold text-dark">Laporan Barang Masuk</h2>
        <small class="text-muted">Laporan untuk Owner - View Only</small>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">
            <div class="dropdown">
                <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-file-export me-1"></i> Export Laporan Barang Masuk
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header text-primary fw-bold"><i class="far fa-file-pdf me-1 text-danger"></i>Export PDF (Per Supplier)</h6></li>
                    <?php if(isset($supplier) && !empty($supplier)): foreach($supplier as $s): ?>
                        <li><a class="dropdown-item py-2" href="<?= base_url('barang_masuk/export/pdf/' . $s['id_supplier']) ?>" target="_blank"><i class="fas fa-print me-2 text-muted"></i><?= htmlspecialchars($s['nama_supplier']) ?></a></li>
                    <?php endforeach; endif; ?>
                    <li><a class="dropdown-item py-2 border-top text-primary fw-semibold" href="<?= base_url('barang_masuk/export/pdf/all') ?>" target="_blank"><i class="fas fa-globe me-2"></i>Semua Supplier</a></li>
                    
                    <li><hr class="dropdown-divider"></li>
                    
                    <li><h6 class="dropdown-header text-success fw-bold"><i class="far fa-file-excel me-1 text-success"></i>Export Excel (Per Supplier)</h6></li>
                    <?php if(isset($supplier) && !empty($supplier)): foreach($supplier as $s): ?>
                        <li><a class="dropdown-item py-2" href="<?= base_url('barang_masuk/export/excel/' . $s['id_supplier']) ?>"><i class="fas fa-file-download me-2 text-muted"></i><?= htmlspecialchars($s['nama_supplier']) ?></a></li>
                    <?php endforeach; endif; ?>
                    <li><a class="dropdown-item py-2 border-top text-success fw-semibold" href="<?= base_url('barang_masuk/export/excel/all') ?>"><i class="fas fa-file-csv me-2"></i>Semua Supplier</a></li>
                </ul>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>Kode/Barang</th><th>Warna</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Masuk</th><th>Supplier</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($masuk as $m): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <span class="badge bg-secondary"><?= $m['kode_produk'] ?? '-' ?></span><br>
                            <span class="fw-semibold text-primary"><?= $m['nama_barang'] ?? '-' ?></span>
                        </td>
                        <td><?= $m['nama_warna'] ?? '-' ?></td>
                        <td><span class="badge bg-success fs-6">+ <?= $m['jumlah_masuk'] ?></span></td>
                        <td><?= $m['satuan'] ?? 'pcs' ?></td>
                        <td><?= date('d M Y', strtotime($m['tgl_masuk'])) ?></td>
                        <td><?= $m['nama_supplier'] ?? '-' ?></td>
                    </tr>
<?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?= $this->endSection() ?>
