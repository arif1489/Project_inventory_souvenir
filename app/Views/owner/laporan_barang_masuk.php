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
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>Kode/Barang</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Masuk</th><th>Supplier</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($masuk as $m): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <span class="badge bg-secondary"><?= $m['kode_produk'] ?? '-' ?></span><br>
                            <span class="fw-semibold text-primary"><?= $m['nama_barang'] ?? '-' ?></span>
                        </td>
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
