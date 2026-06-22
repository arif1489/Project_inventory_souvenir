<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h3 fw-bold text-dark">Laporan Permintaan Barang</h2>
        <small class="text-muted">Laporan untuk Owner - View Only</small>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>User</th><th>Barang yang Diminta</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Request</th><th>Status</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($permintaan as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge bg-secondary"><?= $p['nama_user']??$p['id_user'] ?></span></td>
                        <td class="fw-semibold text-primary"><?= $p['nama_barang']??$p['id_barang'] ?></td>
                        <td><?= $p['jumlah_permintaan'] ?></td>
                        <td><?= $p['satuan']??'pcs' ?></td>
                        <td><?= date('d M Y', strtotime($p['tanggal_request'])) ?></td>
                        <td>
                            <?php if($p['status']=='Menunggu'): ?><span class="badge bg-warning text-dark">Menunggu</span><?php elseif($p['status']=='Disetujui'): ?><span class="badge bg-success">Disetujui</span><?php else: ?><span class="badge bg-danger">Ditolak</span><?php endif; ?>
                            <br><small class="text-muted"><?= $p['keterangan'] ?></small>
                        </td>
                        <td class="text-center">
                            <?php if($p['status']=='Menunggu'): ?>
                            <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $p['id_permintaan'] ?>"><i class="fas fa-check-circle"></i> Proses</button>
                            <?php else: ?><span class="text-muted"><i class="fas fa-check"></i> Selesai</span><?php endif; ?>
                            <a href="<?= base_url('permintaan/delete/'.$p['id_permintaan']) ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Hapus/Arsipkan log ini?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modals -->
<?php foreach($permintaan as $p): ?>
    <?php if($p['status']=='Menunggu'): ?>
    <div class="modal fade" id="editModal<?= $p['id_permintaan'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog"><div class="modal-content">
            <form action="<?= base_url('permintaan/update_status/'.$p['id_permintaan']) ?>" method="post">
                <div class="modal-header"><h5 class="modal-title fw-bold">Proses Permintaan Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body text-start">
                    <div class="alert alert-info">Memproses permintaan dari <strong><?= $p['nama_user'] ?></strong> untuk <strong><?= $p['jumlah_permintaan'] ?>x <?= $p['nama_barang'] ?></strong>.</div>
                    <div class="mb-3"><label class="form-label">Tindakan Keputusan</label><select name="status" class="form-select" required><option value="Disetujui">Setujui Permintaan</option><option value="Ditolak">Tolak Permintaan</option></select></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan Keputusan</button></div>
            </form>
        </div></div>
    </div>
    <?php endif; ?>
<?php endforeach; ?>
<?= $this->endSection() ?>
