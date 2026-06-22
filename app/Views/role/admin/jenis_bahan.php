<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 fw-bold text-dark">Data Jenis Bahan</h2>
    <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-1"></i> Tambah Jenis Bahan
    </button>
</div>

<div class="row">
    <div class="col-md-10">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover datatable align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Jenis Bahan</th>
                                <th>Nama Bahan</th>
                                <th>Warna</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($jenis_bahan as $j): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge bg-secondary"><?= $j['id_jenis_bahan'] ?></span></td>
                                <td class="fw-semibold"><?= $j['nama_bahan'] ?></td>
                                <td><?= empty($j['warna_bahan']) ? '-' : $j['warna_bahan'] ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= preg_replace('/[^a-zA-Z0-9]/', '', $j['id_jenis_bahan']) ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?= base_url('jenis_bahan/delete/'.$j['id_jenis_bahan']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php foreach($jenis_bahan as $j): 
    $safeId = preg_replace('/[^a-zA-Z0-9]/', '', $j['id_jenis_bahan']);
?>
<!-- Edit Modal -->
<div class="modal fade" id="editModal<?= $safeId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('jenis_bahan/update/'.$j['id_jenis_bahan']) ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Jenis Bahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ID Jenis Bahan</label>
                        <input type="text" class="form-control bg-light" value="<?= $j['id_jenis_bahan'] ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Bahan</label>
                        <input type="text" class="form-control" name="nama_bahan" value="<?= $j['nama_bahan'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Warna Bahan</label>
                        <input type="text" class="form-control" name="warna_bahan" value="<?= $j['warna_bahan'] ?? '' ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('jenis_bahan/store') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Jenis Bahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ID Jenis Bahan</label>
                        <input type="text" class="form-control" name="id_jenis_bahan" placeholder="JNS-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Bahan</label>
                        <input type="text" class="form-control" name="nama_bahan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Warna Bahan</label>
                        <input type="text" class="form-control" name="warna_bahan">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
