<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 fw-bold text-dark">Data Barang Keluar</h2>
    <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-1"></i> Catat Barang Keluar
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">
            <div class="dropdown">
                <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-file-export me-1"></i> Export Laporan Barang Keluar
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header text-primary fw-bold"><i class="far fa-file-pdf me-1 text-danger"></i>Export PDF (Per Supplier)</h6></li>
                    <?php if(isset($supplier) && !empty($supplier)): foreach($supplier as $s): ?>
                        <li><a class="dropdown-item py-2" href="<?= base_url('barang_keluar/export/pdf/' . $s['id_supplier']) ?>" target="_blank"><i class="fas fa-print me-2 text-muted"></i><?= htmlspecialchars($s['nama_supplier']) ?></a></li>
                    <?php endforeach; endif; ?>
                    <li><a class="dropdown-item py-2 border-top text-primary fw-semibold" href="<?= base_url('barang_keluar/export/pdf/all') ?>" target="_blank"><i class="fas fa-globe me-2"></i>Semua Supplier</a></li>
                    
                    <li><hr class="dropdown-divider"></li>
                    
                    <li><h6 class="dropdown-header text-success fw-bold"><i class="far fa-file-excel me-1 text-success"></i>Export Excel (Per Supplier)</h6></li>
                    <?php if(isset($supplier) && !empty($supplier)): foreach($supplier as $s): ?>
                        <li><a class="dropdown-item py-2" href="<?= base_url('barang_keluar/export/excel/' . $s['id_supplier']) ?>"><i class="fas fa-file-download me-2 text-muted"></i><?= htmlspecialchars($s['nama_supplier']) ?></a></li>
                    <?php endforeach; endif; ?>
                    <li><a class="dropdown-item py-2 border-top text-success fw-semibold" href="<?= base_url('barang_keluar/export/excel/all') ?>"><i class="fas fa-file-csv me-2"></i>Semua Supplier</a></li>
                </ul>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>Kode/Barang</th><th>Warna</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Keluar</th><th>Supplier</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($keluar as $k): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <span class="badge bg-secondary"><?= $k['kode_produk'] ?? '-' ?></span><br>
                            <span class="fw-semibold text-primary"><?= $k['nama_barang'] ?? '-' ?></span>
                        </td>
                        <td><?= $k['nama_warna'] ?? '-' ?></td>
                        <td><span class="badge bg-warning text-dark fs-6"><?= $k['jumlah_keluar'] ?></span></td>
                        <td><?= $k['satuan'] ?? 'pcs' ?></td>
                        <td><?= date('d M Y', strtotime($k['tgl_keluar'])) ?></td>
                        <td><?= htmlspecialchars($k['nama_supplier'] ?? '-') ?></td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm btn-custom text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $k['id_keluar'] ?>"><i class="fas fa-edit"></i></button>
                            <a href="<?= base_url('barang_keluar/delete/' . $k['id_keluar']) ?>" class="btn btn-danger btn-sm btn-custom" onclick="return confirm('Apakah Anda yakin ingin menghapus data barang keluar ini? Tindakan ini akan mengembalikan stok.')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modals -->
<?php foreach($keluar as $k): ?>
<div class="modal fade" id="editModal<?= $k['id_keluar'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <form action="<?= base_url('barang_keluar/update/' . $k['id_keluar']) ?>" method="post">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Barang Keluar</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-start">
                <div class="mb-3">
                    <label class="form-label text-dark fw-semibold">Sumber Stok Barang</label>
                    <select name="kunci_stok" class="form-select" required>
                        <option value="">Pilih Stok Tersedia...</option>
                        <?php
                        $edit_list = isset($all_barang) ? $all_barang : $barang;
                        foreach($edit_list as $b):
                            $val = $b['id_stok'].'|'.$b['id_barang'].'|'.$b['id_warna'].'|'.$b['id_jenis_bahan'];
                            $selected = ($b['id_barang'] == $k['id_barang'] && $b['id_warna'] == $k['id_warna'] && $b['id_jenis_bahan'] == $k['id_jenis_bahan']) ? 'selected' : '';
                            if(!$selected && $b['jumlah_stok'] <= 0) continue;
                        ?>
                            <option value="<?= $val ?>" <?= $selected ?>>[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' – '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label text-dark fw-semibold">Jumlah Keluar</label><input type="number" class="form-control" name="jumlah_keluar" value="<?= $k['jumlah_keluar'] ?>" min="1" required></div>
                <div class="mb-3">
                    <label class="form-label text-dark fw-semibold">Satuan</label>
                    <select name="satuan" class="form-select" id="editSatuanSelect<?= $k['id_keluar'] ?>" onchange="toggleAddCustomSatuan(this, 'edit<?= $k['id_keluar'] ?>')">
                        <option value="">Pilih Satuan</option>
                        <?php foreach ($satuan_list as $satuan): ?>
                            <option value="<?= $satuan ?>" <?= ($satuan == $k['satuan']) ? 'selected' : '' ?>><?= $satuan ?></option>
                        <?php endforeach; ?>
                        <option value="__custom__">— Tambah Satuan Baru —</option>
                    </select>
                </div>
                <div class="mb-3" id="edit<?= $k['id_keluar'] ?>CustomSatuanDiv" style="display: none;"><label class="form-label text-dark fw-semibold">Satuan Baru</label><input type="text" class="form-control" name="custom_satuan" id="edit<?= $k['id_keluar'] ?>CustomSatuan" placeholder="Masukkan satuan baru"></div>
                <div class="mb-3"><label class="form-label text-dark fw-semibold">Tanggal Keluar</label><input type="date" class="form-control" name="tgl_keluar" value="<?= date('Y-m-d', strtotime($k['tgl_keluar'])) ?>" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
        </form>
    </div></div>
</div>
<?php endforeach; ?>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <form action="<?= base_url('barang_keluar/store') ?>" method="post">
            <div class="modal-header"><h5 class="modal-title fw-bold">Catat Barang Keluar</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Sumber Stok Barang</label>
                    <select name="kunci_stok" class="form-select" required>
                        <option value="">Pilih Stok Tersedia...</option>
                        <?php foreach($barang as $b): ?>
                            <?php if($b['jumlah_stok'] <= 0) continue; ?>
                            <?php $val = $b['id_stok'].'|'.$b['id_barang'].'|'.$b['id_warna'].'|'.$b['id_jenis_bahan']; ?>
                            <option value="<?= $val ?>">[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' – '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">Jumlah Keluar</label><input type="number" class="form-control" name="jumlah_keluar" min="1" required></div>
                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <select name="satuan" class="form-select" id="keluarSatuanSelect" onchange="toggleAddCustomSatuan(this, 'keluar')">
                        <option value="">Pilih Satuan</option>
                        <?php foreach ($satuan_list as $satuan): ?><option value="<?= $satuan ?>"><?= $satuan ?></option><?php endforeach; ?>
                        <option value="__custom__">— Tambah Satuan Baru —</option>
                    </select>
                </div>
                <div class="mb-3" id="keluarCustomSatuanDiv" style="display: none;"><label class="form-label">Satuan Baru</label><input type="text" class="form-control" name="custom_satuan" id="keluarCustomSatuan" placeholder="Masukkan satuan baru"></div>
                <div class="mb-3"><label class="form-label">Tanggal Keluar</label><input type="date" class="form-control" name="tgl_keluar" value="<?= date('Y-m-d') ?>" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div></div>
</div>

<script>
function toggleAddCustomSatuan(selectElement, prefix) {
    const d = document.getElementById(prefix + 'CustomSatuanDiv'), i = document.getElementById(prefix + 'CustomSatuan');
    if (!d || !i) return;
    if (selectElement.value === '__custom__') { d.style.display = 'block'; i.required = true; }
    else { d.style.display = 'none'; i.required = false; i.value = ''; }
}
</script>
<?= $this->endSection() ?>
