<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 fw-bold text-dark">Data Barang Masuk</h2>
    <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-1"></i> Tambah Barang Masuk
    </button>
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
                    <tr>
                        <th>No</th><th>Kode/Barang</th><th>Warna</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Masuk</th><th>Supplier</th><th class="text-center">Aksi</th>
                    </tr>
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
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm btn-custom text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $m['id_masuk'] ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="<?= base_url('barang_masuk/delete/' . $m['id_masuk']) ?>" class="btn btn-danger btn-sm btn-custom" onclick="return confirm('Apakah Anda yakin ingin menghapus data barang masuk ini? Tindakan ini akan mengurangi stok kembali.')">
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

<!-- Edit Modals -->
<?php foreach($masuk as $m): ?>
<div class="modal fade" id="editModal<?= $m['id_masuk'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('barang_masuk/update/' . $m['id_masuk']) ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Barang Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Data Stok Barang Tujuan</label>
                        <select name="kunci_stok" class="form-select" required>
                            <option value="">Pilih Entri Stok Tujuan...</option>
                            <?php foreach($barang as $b): ?>
                                <?php $val = $b['id_stok'].'|'.$b['id_barang'].'|'.$b['id_warna'].'|'.$b['id_jenis_bahan'];
                                $selected = ($b['id_barang'] == $m['id_barang'] && $b['id_warna'] == $m['id_warna'] && $b['id_jenis_bahan'] == $m['id_jenis_bahan']) ? 'selected' : ''; ?>
                                <option value="<?= $val ?>" <?= $selected ?>>[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' warna '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Supplier <small class="text-muted">(opsional)</small></label>
                        <select name="id_supplier" class="form-select">
                            <option value="">— Tanpa Supplier —</option>
                            <?php if(isset($supplier)): foreach($supplier as $s): ?>
                            <option value="<?= $s['id_supplier'] ?>" <?= ($s['id_supplier'] == $m['id_supplier']) ? 'selected' : '' ?>><?= $s['nama_supplier'] ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Jumlah Masuk</label>
                        <input type="number" class="form-control" name="jumlah_masuk" value="<?= $m['jumlah_masuk'] ?>" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Satuan</label>
                        <select name="satuan" class="form-select" id="editSatuanSelect<?= $m['id_masuk'] ?>" onchange="toggleAddCustomSatuan(this, 'edit<?= $m['id_masuk'] ?>')">
                            <option value="">Pilih Satuan</option>
                            <?php foreach ($satuan_list as $satuan): ?>
                                <option value="<?= $satuan ?>" <?= ($satuan == $m['satuan']) ? 'selected' : '' ?>><?= $satuan ?></option>
                            <?php endforeach; ?>
                            <option value="__custom__">— Tambah Satuan Baru —</option>
                        </select>
                    </div>
                    <div class="mb-3" id="edit<?= $m['id_masuk'] ?>CustomSatuanDiv" style="display: none;">
                        <label class="form-label text-dark fw-semibold">Satuan Baru</label>
                        <input type="text" class="form-control" name="custom_satuan" id="edit<?= $m['id_masuk'] ?>CustomSatuan" placeholder="Masukkan satuan baru">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Tanggal Masuk</label>
                        <input type="date" class="form-control" name="tgl_masuk" value="<?= date('Y-m-d', strtotime($m['tgl_masuk'])) ?>" required>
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
            <form action="<?= base_url('barang_masuk/store') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Barang Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Data Stok Barang Tujuan</label>
                        <select name="kunci_stok" class="form-select" required>
                            <option value="">Pilih Entri Stok Tujuan...</option>
                            <?php foreach($barang as $b): ?>
                                <?php $val = $b['id_stok'].'|'.$b['id_barang'].'|'.$b['id_warna'].'|'.$b['id_jenis_bahan']; ?>
                                <option value="<?= $val ?>">[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' warna '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih entri stok sesuai barang, warna, dan bahannya.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Supplier <small class="text-muted">(opsional)</small></label>
                        <select name="id_supplier" class="form-select">
                            <option value="">— Tanpa Supplier —</option>
                            <?php if(isset($supplier)): foreach($supplier as $s): ?>
                            <option value="<?= $s['id_supplier'] ?>"><?= $s['nama_supplier'] ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Masuk</label>
                        <input type="number" class="form-control" name="jumlah_masuk" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Satuan</label>
                        <select name="satuan" class="form-select" id="addSatuanSelect" onchange="toggleAddCustomSatuan(this, 'add')">
                            <option value="">Pilih Satuan</option>
                            <?php foreach ($satuan_list as $satuan): ?>
                                <option value="<?= $satuan ?>"><?= $satuan ?></option>
                            <?php endforeach; ?>
                            <option value="__custom__">— Tambah Satuan Baru —</option>
                        </select>
                    </div>
                    <div class="mb-3" id="addCustomSatuanDiv" style="display: none;">
                        <label class="form-label">Satuan Baru</label>
                        <input type="text" class="form-control" name="custom_satuan" id="addCustomSatuan" placeholder="Masukkan satuan baru">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" class="form-control" name="tgl_masuk" value="<?= date('Y-m-d') ?>" required>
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
