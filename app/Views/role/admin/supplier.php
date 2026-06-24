<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 fw-bold text-dark">Data Supplier</h2>
    <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-1"></i> Tambah Supplier
    </button>
</div>

<div class="row">
    <div class="col-md-10">
        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="supplierTable" class="table table-striped table-hover datatable align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Supplier</th>
                                <th>Nama Supplier</th>
                                <th>Lokasi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($supplier)): ?>
                                <?php $no = 1; foreach($supplier as $s): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($s['kode_supplier'] ?? '-') ?></td>
                                    <td class="fw-semibold"><?= esc($s['nama_supplier'] ?? '-') ?></td>
                                    <td><?= esc($s['lokasi'] ?? '-') ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= preg_replace('/[^a-zA-Z0-9]/', '', $s['id_supplier']) ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= base_url('supplier/delete/'.$s['id_supplier']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada data supplier.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($supplier)): ?>
    <?php foreach($supplier as $s): 
        $safeId = preg_replace('/[^a-zA-Z0-9]/', '', $s['id_supplier']);
    ?>
    <div class="modal fade" id="editModal<?= $safeId ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('supplier/update/'.$s['id_supplier']) ?>" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Supplier</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ID Supplier</label>
                            <input type="text" class="form-control bg-light" value="<?= esc($s['id_supplier']) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kode Supplier</label>
                            <input type="text" class="form-control" name="kode_supplier" value="<?= esc($s['kode_supplier'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" class="form-control" name="nama_supplier" value="<?= esc($s['nama_supplier'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="lokasi" value="<?= esc($s['lokasi'] ?? '') ?>" required>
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
<?php endif; ?>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('supplier/store') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_supplier" value="">
                    <div class="mb-3">
                        <label class="form-label">Kode Supplier</label>
                        <input type="text" class="form-control" name="kode_supplier" id="add_kode_supplier" list="existing-kode-list" required autocomplete="off">
                        <datalist id="existing-kode-list">
                            <?php if(!empty($supplier)): foreach($supplier as $s): ?>
                                <option value="<?= esc($s['kode_supplier'] ?? '') ?>"><?= esc($s['nama_supplier'] ?? '') ?> (<?= esc($s['lokasi'] ?? '') ?>)</option>
                            <?php endforeach; endif; ?>
                        </datalist>
                        <div id="add-kode-feedback" class="form-text"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" class="form-control" name="nama_supplier" id="add_nama_supplier" list="existing-nama-list" required autocomplete="off">
                        <datalist id="existing-nama-list">
                            <?php if(!empty($supplier)): foreach($supplier as $s): ?>
                                <option value="<?= esc($s['nama_supplier'] ?? '') ?>"><?= esc($s['kode_supplier'] ?? '') ?> (<?= esc($s['lokasi'] ?? '') ?>)</option>
                            <?php endforeach; endif; ?>
                        </datalist>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" class="form-control" name="lokasi" id="add_lokasi_supplier" list="existing-lokasi-list" required autocomplete="off">
                        <datalist id="existing-lokasi-list">
                            <?php 
                            if(!empty($supplier)): 
                                $uniqueLocations = array_unique(array_filter(array_map(function($s) { return $s['lokasi'] ?? ''; }, $supplier)));
                                foreach($uniqueLocations as $loc): 
                            ?>
                                <option value="<?= esc($loc) ?>"></option>
                            <?php endforeach; endif; ?>
                        </datalist>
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

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Real-time duplicate check for Kode Supplier in Add Modal
    const existingSuppliers = <?= json_encode(array_map(function($s) {
        return [
            'kode' => $s['kode_supplier'] ?? '',
            'nama' => $s['nama_supplier'] ?? '',
            'lokasi' => $s['lokasi'] ?? ''
        ];
    }, $supplier ?? [])) ?>;

    const input = document.getElementById('add_kode_supplier');
    const feedback = document.getElementById('add-kode-feedback');

    if (input) {
        input.addEventListener('input', function() {
            const val = this.value.trim().toUpperCase();
            const match = existingSuppliers.find(s => s.kode.toUpperCase() === val);
            if (match) {
                feedback.className = "form-text text-danger mt-1";
                feedback.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Kode supplier ini sudah digunakan oleh <strong>' + match.nama + '</strong> (' + match.lokasi + ')';
                this.setCustomValidity("Kode supplier sudah digunakan");
            } else {
                feedback.className = "form-text text-success mt-1";
                feedback.innerHTML = val ? '<i class="fas fa-check-circle me-1"></i> Kode supplier tersedia' : '';
                this.setCustomValidity("");
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
