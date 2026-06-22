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
            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#historiModal">
                <i class="fas fa-history me-1"></i> Histori Barang Keluar
                <span class="badge bg-secondary ms-1"><?= isset($histori) ? count($histori) : 0 ?></span>
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>Kode/Barang</th><th>Warna</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Keluar</th><th class="text-center">Aksi</th></tr>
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

<!-- Modal Histori Barang Keluar -->
<?php if(isset($histori) && !empty($histori)): ?>
<div class="modal fade" id="historiModal" tabindex="-1" aria-labelledby="historiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                <div><h5 class="modal-title fw-bold text-white" id="historiModalLabel"><i class="fas fa-history me-2"></i>Histori Barang Keluar</h5><small class="text-white opacity-75">Seluruh riwayat transaksi & koreksi barang keluar</small></div>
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
                    <?php $accent = $h['aksi']=='Tambah' ? '#10b981' : ($h['aksi']=='Edit' ? '#f59e0b' : '#ef4444'); $bc = $h['aksi']=='Tambah' ? 'bg-success' : ($h['aksi']=='Edit' ? 'bg-warning text-dark' : 'bg-danger'); ?>
                    <div class="histori-item border rounded-3 p-3 mb-3 position-relative" data-status="<?= $h['aksi'] ?>" data-search="<?= strtolower(htmlspecialchars($h['detail'] . ' ' . $h['nama_user'])) ?>">
                        <div style="position:absolute;left:0;top:0;bottom:0;width:4px;border-radius:4px 0 0 4px;background:<?= $accent ?>;">&nbsp;</div>
                        <div class="ps-2">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                <div class="fw-bold text-dark" style="max-width:80%;"><?= htmlspecialchars($h['detail']) ?></div>
                                <span class="badge <?= $bc ?>"><i class="fas fa-tag me-1"></i><?= $h['aksi'] ?></span>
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
            <h5 class="modal-title fw-bold text-white"><i class="fas fa-history me-2"></i>Histori Barang Keluar</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center text-muted py-5"><i class="fas fa-inbox fa-3x mb-3 opacity-50"></i><p>Belum ada histori aktivitas</p></div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button></div>
    </div></div>
</div>
<?php endif; ?>

<script>
function toggleAddCustomSatuan(selectElement, prefix) {
    const d = document.getElementById(prefix + 'CustomSatuanDiv'), i = document.getElementById(prefix + 'CustomSatuan');
    if (!d || !i) return;
    if (selectElement.value === '__custom__') { d.style.display = 'block'; i.required = true; }
    else { d.style.display = 'none'; i.required = false; i.value = ''; }
}
(function() {
    const fb = document.querySelectorAll('#historiModal .histori-filter'), si = document.getElementById('histori-search'), items = document.querySelectorAll('#historiModal .histori-item'), vc = document.getElementById('histori-visible-count');
    function apply() {
        const f = (document.querySelector('#historiModal .histori-filter.active')||{}).dataset?.filter||'all', q = si ? si.value.toLowerCase() : '';
        let c = 0; items.forEach(item => { const s = (f==='all'||item.dataset.status===f)&&(!q||item.dataset.search.includes(q)); item.style.display=s?'':'none'; if(s) c++; }); if(vc) vc.textContent=c;
    }
    fb.forEach(btn => btn.addEventListener('click', function() {
        fb.forEach(b => { b.classList.remove('active','btn-primary','btn-success','btn-warning','btn-danger','text-dark'); b.classList.add('btn-outline-'+(b.dataset.filter==='all'?'secondary':b.dataset.filter==='Tambah'?'success':b.dataset.filter==='Edit'?'warning':'danger')); });
        this.classList.add('active'); this.classList.remove('btn-outline-secondary','btn-outline-success','btn-outline-warning','btn-outline-danger');
        const f=this.dataset.filter; this.classList.add(f==='all'?'btn-primary':f==='Tambah'?'btn-success':f==='Hapus'?'btn-danger':'btn-warning'); if(f==='Edit') this.classList.add('text-dark');
        apply();
    }));
    if(si) si.addEventListener('input', apply);
})();
</script>
<?= $this->endSection() ?>
