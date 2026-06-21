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
            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#historiModal">
                <i class="fas fa-history me-1"></i> Histori Barang Masuk
                <span class="badge bg-secondary ms-1"><?= isset($histori) ? count($histori) : 0 ?></span>
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th><th>Kode/Barang</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Masuk</th><th>Supplier</th><th class="text-center">Aksi</th>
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
                                <option value="<?= $val ?>" <?= $selected ?>>[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' – '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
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
                                <option value="<?= $val ?>">[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' – '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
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

<!-- Modal Histori Barang Masuk -->
<?php if(isset($histori) && !empty($histori)): ?>
<div class="modal fade" id="historiModal" tabindex="-1" aria-labelledby="historiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                <div>
                    <h5 class="modal-title fw-bold text-white" id="historiModalLabel"><i class="fas fa-history me-2"></i>Histori Barang Masuk</h5>
                    <small class="text-white opacity-75">Seluruh riwayat transaksi & koreksi barang masuk</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 border-bottom bg-light d-flex flex-wrap gap-2 align-items-center">
                    <span class="fw-semibold text-muted me-2"><i class="fas fa-filter me-1"></i>Filter Aksi:</span>
                    <button class="btn btn-sm btn-primary histori-filter active" data-filter="all">Semua</button>
                    <button class="btn btn-sm btn-outline-success histori-filter" data-filter="Tambah">Tambah</button>
                    <button class="btn btn-sm btn-outline-warning histori-filter" data-filter="Edit">Edit</button>
                    <button class="btn btn-sm btn-outline-danger histori-filter" data-filter="Hapus">Hapus</button>
                    <div class="ms-auto"><input type="text" class="form-control form-control-sm" id="histori-search" placeholder="Cari aktivitas..." style="width:200px;"></div>
                </div>
                <div class="p-3" id="histori-list">
                    <?php foreach($histori as $h): ?>
                    <?php $accent = $h['aksi']=='Tambah' ? '#10b981' : ($h['aksi']=='Edit' ? '#f59e0b' : '#ef4444'); $badgeClass = $h['aksi']=='Tambah' ? 'bg-success' : ($h['aksi']=='Edit' ? 'bg-warning text-dark' : 'bg-danger'); ?>
                    <div class="histori-item border rounded-3 p-3 mb-3 position-relative" data-status="<?= $h['aksi'] ?>" data-search="<?= strtolower(htmlspecialchars($h['detail'] . ' ' . $h['nama_user'])) ?>">
                        <div style="position:absolute;left:0;top:0;bottom:0;width:4px;border-radius:4px 0 0 4px;background:<?= $accent ?>;">&nbsp;</div>
                        <div class="ps-2">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                <div class="fw-bold text-dark" style="max-width:80%;"><?= htmlspecialchars($h['detail']) ?></div>
                                <span class="badge <?= $badgeClass ?>"><i class="fas fa-tag me-1"></i><?= $h['aksi'] ?></span>
                            </div>
                            <div class="mt-2 d-flex flex-wrap gap-3">
                                <small class="text-muted"><i class="fas fa-user me-1"></i><?= htmlspecialchars($h['nama_user']) ?></small>
                                <small class="text-muted"><i class="fas fa-calendar me-1"></i><?= date('d M Y, H:i', strtotime($h['created_at'])) ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <small class="text-muted me-auto">Total: <strong id="histori-visible-count"><?= count($histori) ?></strong> entri</small>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="modal fade" id="historiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
            <h5 class="modal-title fw-bold text-white"><i class="fas fa-history me-2"></i>Histori Barang Masuk</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center text-muted py-5"><i class="fas fa-inbox fa-3x mb-3 opacity-50"></i><p>Belum ada histori aktivitas</p></div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button></div>
    </div></div>
</div>
<?php endif; ?>

<script>
function toggleAddCustomSatuan(selectElement, prefix) {
    const customDiv = document.getElementById(prefix + 'CustomSatuanDiv');
    const customInput = document.getElementById(prefix + 'CustomSatuan');
    if (!customDiv || !customInput) return;
    if (selectElement.value === '__custom__') { customDiv.style.display = 'block'; customInput.required = true; }
    else { customDiv.style.display = 'none'; customInput.required = false; customInput.value = ''; }
}
(function() {
    const filterBtns = document.querySelectorAll('#historiModal .histori-filter');
    const searchInput = document.getElementById('histori-search');
    const items = document.querySelectorAll('#historiModal .histori-item');
    const visibleCount = document.getElementById('histori-visible-count');
    function applyFilter() {
        const filter = (document.querySelector('#historiModal .histori-filter.active') || {}).dataset?.filter || 'all';
        const q = searchInput ? searchInput.value.toLowerCase() : '';
        let c = 0;
        items.forEach(item => {
            const show = (filter === 'all' || item.dataset.status === filter) && (!q || item.dataset.search.includes(q));
            item.style.display = show ? '' : 'none';
            if (show) c++;
        });
        if (visibleCount) visibleCount.textContent = c;
    }
    filterBtns.forEach(btn => btn.addEventListener('click', function() {
        filterBtns.forEach(b => { b.classList.remove('active','btn-primary','btn-success','btn-warning','btn-danger','text-dark'); b.classList.add('btn-outline-' + (b.dataset.filter==='all'?'secondary':b.dataset.filter==='Tambah'?'success':b.dataset.filter==='Edit'?'warning':'danger')); });
        this.classList.add('active'); this.classList.remove('btn-outline-secondary','btn-outline-success','btn-outline-warning','btn-outline-danger');
        const f = this.dataset.filter; this.classList.add(f==='all'?'btn-primary':f==='Tambah'?'btn-success':f==='Edit'?'btn-warning text-dark':'btn-danger'.split(' ')[0]);
        if(f==='Edit') this.classList.add('text-dark');
        applyFilter();
    }));
    if (searchInput) searchInput.addEventListener('input', applyFilter);
})();
</script>
<?= $this->endSection() ?>
