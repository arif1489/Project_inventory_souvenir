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
        <div class="d-flex justify-content-end mb-3 gap-2">
            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#historiModal">
                <i class="fas fa-history me-1"></i> Histori Masuk
                <span class="badge bg-secondary ms-1"><?= !empty($histori) ? count($histori) : 0 ?></span>
            </button>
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
                        <th>No</th><th>Kode Barang</th><th>Nama Barang</th><th>Warna</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Masuk</th><th>Supplier</th><th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($masuk as $m): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($m['kode_produk'] ?? '-') ?></td>
                        <td class="fw-semibold text-primary"><?= esc($m['nama_barang'] ?? '-') ?></td>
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
                                <option value="<?= $val ?>" data-satuan="<?= esc($b['satuan'] ?? 'pcs') ?>" <?= $selected ?>>[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' warna '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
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
                        <div class="input-group">
                            <input type="number" class="form-control" name="jumlah_masuk" value="<?= $m['jumlah_masuk'] ?>" min="1" required>
                            <span class="input-group-text bg-light text-muted satuan-label"><?= esc($m['satuan'] ?? 'pcs') ?></span>
                        </div>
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
                                <option value="<?= $val ?>" data-satuan="<?= esc($b['satuan'] ?? 'pcs') ?>">[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' warna '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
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
                        <div class="input-group">
                            <input type="number" class="form-control" name="jumlah_masuk" min="1" required>
                            <span class="input-group-text bg-light text-muted satuan-label">-</span>
                        </div>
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
<div class="modal fade" id="historiModal" tabindex="-1" aria-labelledby="historiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header" style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);">
                <div>
                    <h5 class="modal-title fw-bold text-white" id="historiModalLabel"><i class="fas fa-history me-2"></i>Histori Barang Masuk</h5>
                    <small class="text-white opacity-75">Seluruh riwayat pencatatan barang masuk</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 border-bottom bg-light d-flex flex-wrap gap-2 align-items-center">
                    <span class="fw-semibold text-muted me-2"><i class="fas fa-filter me-1"></i>Filter Bulan:</span>
                    <button class="btn btn-sm btn-primary filter-month active" data-month="all">Semua</button>
                    <?php 
                    $months = [];
                    if (!empty($histori)) {
                        foreach ($histori as $h) {
                            $time = strtotime($h['created_at']);
                            $ym = date('Y-m', $time);
                            $monthNum = (int)date('m', $time);
                            $year = date('Y', $time);
                            $bulanIndo = [
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ];
                            $months[$ym] = $bulanIndo[$monthNum] . ' ' . $year;
                        }
                        krsort($months);
                    }
                    foreach ($months as $ym => $name):
                    ?>
                        <button class="btn btn-sm btn-outline-secondary filter-month" data-month="<?= $ym ?>"><?= $name ?></button>
                    <?php endforeach; ?>
                    <div class="ms-auto"><input type="text" class="form-control form-control-sm" id="histori-search" placeholder="Cari histori..." style="width:200px;"></div>
                </div>
                <div class="p-3 bg-light" id="histori-list" style="max-height: 400px; overflow-y: auto;">
                    <?php if (empty($histori)): ?>
                        <div class="text-center text-muted py-5"><i class="fas fa-inbox fa-3x mb-3 opacity-50"></i><p>Belum ada histori aktivitas</p></div>
                    <?php else: foreach ($histori as $h): ?>
                        <div class="histori-item border rounded-3 p-3 mb-3 bg-white position-relative shadow-sm" data-month="<?= date('Y-m', strtotime($h['created_at'])) ?>" data-search="<?= strtolower(esc($h['detail'] . ' ' . $h['nama_user'])) ?>">
                            <div style="position:absolute;left:0;top:0;bottom:0;width:4px;border-radius:4px 0 0 4px;background:<?= $h['aksi'] === 'Tambah' ? '#10b981' : ($h['aksi'] === 'Edit' ? '#f59e0b' : '#ef4444') ?>;">&nbsp;</div>
                            <div class="ps-2">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <span class="fw-semibold text-dark" style="font-size:0.95rem;"><?= esc($h['detail']) ?></span>
                                    </div>
                                    <div>
                                        <?php if ($h['aksi'] === 'Tambah'): ?>
                                            <span class="badge bg-success"><i class="fas fa-plus-circle me-1"></i>Tambah</span>
                                        <?php elseif ($h['aksi'] === 'Edit'): ?>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-edit me-1"></i>Edit</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><i class="fas fa-trash me-1"></i>Hapus</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="mt-2 d-flex flex-wrap gap-3">
                                    <small class="text-muted"><i class="fas fa-user me-1"></i><?= esc($h['nama_user']) ?></small>
                                    <small class="text-muted"><i class="fas fa-calendar me-1"></i><?= date('d M Y H:i:s', strtotime($h['created_at'])) ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
            <div class="modal-footer border-top bg-light">
                <small class="text-muted me-auto">Menampilkan <strong id="histori-visible-count"><?= !empty($histori) ? count($histori) : 0 ?></strong> dari total <strong><?= !empty($histori) ? count($histori) : 0 ?></strong> entri histori</small>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Update satuan label on stock selection change
    $('select[name="kunci_stok"]').on('change', function() {
        const selectedOpt = $(this).find('option:selected');
        const satuan = selectedOpt.data('satuan') || '-';
        const modal = $(this).closest('.modal');
        modal.find('.satuan-label').text(satuan);
    });

    // History filtering
    const fb = document.querySelectorAll('.filter-month');
    const si = document.getElementById('histori-search');
    const items = document.querySelectorAll('.histori-item');
    const vc = document.getElementById('histori-visible-count');
    
    function apply() {
        const activeBtn = document.querySelector('.filter-month.active');
        const m = activeBtn ? activeBtn.dataset.month : 'all';
        const q = si ? si.value.toLowerCase() : '';
        let c = 0;
        items.forEach(i => {
            const matchesMonth = (m === 'all' || i.dataset.month === m);
            const matchesQuery = (!q || i.dataset.search.includes(q));
            const isVisible = matchesMonth && matchesQuery;
            i.style.display = isVisible ? '' : 'none';
            if (isVisible) c++;
        });
        if (vc) vc.textContent = c;
    }
    
    fb.forEach(btn => btn.addEventListener('click', function(e) {
        e.preventDefault();
        fb.forEach(b => {
            b.classList.remove('active', 'btn-primary');
            b.classList.add('btn-outline-secondary');
        });
        this.classList.remove('btn-outline-secondary');
        this.classList.add('active', 'btn-primary');
        apply();
    }));
    
    if (si) {
        si.addEventListener('input', apply);
    }
});
</script>
<?= $this->endSection() ?>
