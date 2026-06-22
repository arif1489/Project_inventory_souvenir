<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h3 fw-bold text-dark">Laporan Barang Keluar</h2>
        <small class="text-muted">Laporan untuk Owner - View Only</small>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>Kode/Barang</th><th>Warna</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Keluar</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($keluar as $k): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge bg-secondary"><?= $k['kode_produk'] ?? '-' ?></span><br><span class="fw-semibold text-primary"><?= $k['nama_barang'] ?? '-' ?></span></td>
                        <td><?= $k['nama_warna'] ?? '-' ?></td>
                        <td><span class="badge bg-warning text-dark fs-6"><?= $k['jumlah_keluar'] ?></span></td>
                        <td><?= $k['satuan'] ?? 'pcs' ?></td>
                        <td><?= date('d M Y', strtotime($k['tgl_keluar'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
