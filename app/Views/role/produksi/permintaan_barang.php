<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 fw-bold text-dark">Request Barang</h2>
    <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fas fa-plus me-1"></i> Ajukan Permintaan
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#historiModal">
                <i class="fas fa-history me-1"></i> Histori Permintaan
                <span class="badge bg-secondary ms-1"><?= count($permintaan) ?></span>
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>User</th><th>Barang yang Diminta</th><th>Warna</th><th>Jumlah</th><th>Satuan</th><th>Tanggal Request</th><th>Status</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($permintaan as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge bg-secondary"><?= $p['nama_user']??$p['id_user'] ?></span></td>
                        <td class="fw-semibold text-primary">
                            <?= $p['nama_barang']??$p['id_barang'] ?>
                            <?php if(!empty($p['nama_bahan'])): ?>
                                <br><small class="text-muted">Bahan: <?= $p['nama_bahan'] ?><?= !empty($p['warna_bahan']) ? ' ['.$p['warna_bahan'].']' : '' ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= $p['nama_warna'] ?? '-' ?></td>
                        <td><?= $p['jumlah_permintaan'] ?></td>
                        <td><?= $p['satuan']??'pcs' ?></td>
                        <td><?= date('d M Y', strtotime($p['tanggal_request'])) ?></td>
                        <td><?php if($p['status']=='Menunggu'): ?><span class="badge bg-warning text-dark">Menunggu</span><?php elseif($p['status']=='Disetujui'): ?><span class="badge bg-success">Disetujui</span><?php else: ?><span class="badge bg-danger">Ditolak</span><?php endif; ?><br><small class="text-muted"><?= $p['keterangan'] ?></small></td>
                        <td class="text-center">
                            <?php if($p['status']=='Menunggu'): ?>
                            <button class="btn btn-sm btn-outline-primary animate-hover" data-bs-toggle="modal" data-bs-target="#staffEditModal<?= $p['id_permintaan'] ?>"><i class="fas fa-edit"></i> Edit</button>
                            <a href="<?= base_url('permintaan/delete/'.$p['id_permintaan']) ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Yakin ingin menghapus pengajuan ini?')"><i class="fas fa-trash"></i> Delete</a>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- staffEdit Modals -->
<?php foreach($permintaan as $p): ?>
    <?php if($p['status']=='Menunggu'): ?>
    <div class="modal fade" id="staffEditModal<?= $p['id_permintaan'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog"><div class="modal-content">
            <form action="<?= base_url('permintaan/update/'.$p['id_permintaan']) ?>" method="post">
                <div class="modal-header"><h5 class="modal-title fw-bold text-dark">Edit Permintaan Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body text-start">
                    <input type="hidden" name="status" value="Menunggu">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Pilih Stok Barang Gudang</label>
                        <select name="kunci_stok" class="form-select" required>
                            <option value="">Pilih Entri Stok Gudang...</option>
                            <?php foreach($barang as $b): ?>
                                <?php 
                                $val = $b['id_stok'].'|'.$b['id_barang'].'|'.$b['id_warna'].'|'.$b['id_jenis_bahan'];
                                $selected = ($b['id_barang'] == $p['id_barang'] && $b['id_warna'] == $p['id_warna'] && $b['id_jenis_bahan'] == $p['id_jenis_bahan']) ? 'selected' : '';
                                if ($b['jumlah_stok'] > 0 || $selected):
                                ?>
                                    <option value="<?= $val ?>" <?= $selected ?>>[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' warna '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label text-dark fw-semibold">Jumlah</label><input type="number" class="form-control" name="jumlah_permintaan" value="<?= $p['jumlah_permintaan'] ?>" min="1" required></div>
                    <div class="mb-3"><label class="form-label text-dark fw-semibold">Tanggal Request</label><input type="date" class="form-control" name="tanggal_request" value="<?= date('Y-m-d', strtotime($p['tanggal_request'])) ?>" required></div>
                    <div class="mb-3"><label class="form-label text-dark fw-semibold">Keterangan / Alasan</label><textarea class="form-control" name="keterangan" rows="3" required><?= $p['keterangan'] ?></textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
            </form>
        </div></div>
    </div>
    <?php endif; ?>
<?php endforeach; ?>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <form action="<?= base_url('permintaan/store') ?>" method="post">
            <div class="modal-header"><h5 class="modal-title fw-bold">Ajukan Permintaan Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Pilih Stok Barang Gudang</label>
                    <select name="kunci_stok" class="form-select" required>
                        <option value="">Pilih Entri Stok Gudang...</option>
                        <?php foreach($barang as $b): ?>
                            <?php if ($b['jumlah_stok'] > 0): ?>
                                <?php $val = $b['id_stok'].'|'.$b['id_barang'].'|'.$b['id_warna'].'|'.$b['id_jenis_bahan']; ?>
                                <option value="<?= $val ?>">[<?= $b['kode_produk'] ?? '' ?>] <?= $b['nama_barang'] ?><?= !empty($b['nama_warna']) ? ' warna '.$b['nama_warna'] : '' ?><?= !empty($b['nama_bahan']) ? ' (Bahan: '.$b['nama_bahan'].(!empty($b['warna_bahan']) ? ' ['.$b['warna_bahan'].']' : '').')' : '' ?> (Stok: <?= $b['jumlah_stok'] ?>)</option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Hanya dapat mengajukan permintaan untuk barang yang tersedia di gudang.</small>
                </div>
                <div class="mb-3"><label class="form-label">Jumlah</label><input type="number" class="form-control" name="jumlah_permintaan" min="1" required></div>
                <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" class="form-control" name="tanggal_request" value="<?= date('Y-m-d') ?>" required></div>
                <div class="mb-3"><label class="form-label">Keterangan / Alasan</label><textarea class="form-control" name="keterangan" rows="3" required placeholder="Misal: Untuk kebutuhan stok offline mingguan"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Ajukan</button></div>
        </form>
    </div></div>
</div>

<!-- Modal Histori Permintaan -->
<div class="modal fade" id="historiModal" tabindex="-1" aria-labelledby="historiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
        <div class="modal-header" style="background:linear-gradient(135deg,#6366f1 0%,#4f46e5 100%);">
            <div><h5 class="modal-title fw-bold text-white" id="historiModalLabel"><i class="fas fa-history me-2"></i>Histori Permintaan Barang</h5><small class="text-white opacity-75">Seluruh riwayat pengajuan permintaan Anda</small></div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-0">
            <div class="p-3 border-bottom bg-light d-flex flex-wrap gap-2 align-items-center">
                <span class="fw-semibold text-muted me-2"><i class="fas fa-filter me-1"></i>Filter:</span>
                <button class="btn btn-sm btn-primary histori-filter active" data-filter="all">Semua</button>
                <button class="btn btn-sm btn-outline-warning histori-filter" data-filter="Menunggu">Menunggu</button>
                <button class="btn btn-sm btn-outline-success histori-filter" data-filter="Disetujui">Disetujui</button>
                <button class="btn btn-sm btn-outline-danger histori-filter" data-filter="Ditolak">Ditolak</button>
                <div class="ms-auto"><input type="text" class="form-control form-control-sm" id="histori-search" placeholder="Cari barang..." style="width:200px;"></div>
            </div>
            <div class="p-3" id="histori-list">
                <?php if(empty($permintaan)): ?>
                <div class="text-center text-muted py-5"><i class="fas fa-inbox fa-3x mb-3 opacity-50"></i><p>Belum ada histori permintaan</p></div>
                <?php else: foreach($permintaan as $h): ?>
                <?php $accent=$h['status']=='Disetujui'?'#10b981':($h['status']=='Ditolak'?'#ef4444':'#f59e0b'); ?>
                <div class="histori-item border rounded-3 p-3 mb-3 position-relative" data-status="<?= $h['status'] ?>" data-search="<?= strtolower(($h['nama_barang']??'').' '.($h['nama_warna']??'').' '.($h['nama_bahan']??'').' '.($h['nama_user']??'')) ?>">
                    <div style="position:absolute;left:0;top:0;bottom:0;width:4px;border-radius:4px 0 0 4px;background:<?= $accent ?>;">&nbsp;</div>
                    <div class="ps-2">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div>
                                <span class="fw-bold text-primary"><?= $h['nama_barang']??$h['id_barang'] ?></span>
                                <?php if(!empty($h['nama_warna'])): ?><span class="badge bg-secondary ms-1">Warna: <?= $h['nama_warna'] ?></span><?php endif; ?>
                                <?php if(!empty($h['nama_bahan'])): ?><span class="badge bg-info text-dark ms-1">Bahan: <?= $h['nama_bahan'] ?><?= !empty($h['warna_bahan']) ? ' ['.$h['warna_bahan'].']' : '' ?></span><?php endif; ?>
                                <span class="text-muted ms-2">— <?= $h['jumlah_permintaan'] ?> <?= $h['satuan']??'pcs' ?></span>
                            </div>
                            <div><?php if($h['status']=='Menunggu'): ?><span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Menunggu</span><?php elseif($h['status']=='Disetujui'): ?><span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Disetujui</span><?php else: ?><span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Ditolak</span><?php endif; ?></div>
                        </div>
                        <div class="mt-1 d-flex flex-wrap gap-3">
                            <small class="text-muted"><i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($h['tanggal_request'])) ?></small>
                            <?php if($h['keterangan']): ?><small class="text-muted"><i class="fas fa-comment me-1"></i><?= htmlspecialchars($h['keterangan']) ?></small><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
        <div class="modal-footer border-top bg-light">
            <small class="text-muted me-auto">Total: <strong id="histori-visible-count"><?= count($permintaan) ?></strong> entri</small>
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
        </div>
    </div></div>
</div>
<script>
(function(){const fb=document.querySelectorAll('.histori-filter'),si=document.getElementById('histori-search'),items=document.querySelectorAll('.histori-item'),vc=document.getElementById('histori-visible-count');function apply(){const f=(document.querySelector('.histori-filter.active')||{}).dataset?.filter||'all',q=si?si.value.toLowerCase():'';let c=0;items.forEach(i=>{const s=(f==='all'||i.dataset.status===f)&&(!q||i.dataset.search.includes(q));i.style.display=s?'':'none';if(s)c++;});if(vc)vc.textContent=c;}fb.forEach(btn=>btn.addEventListener('click',function(){fb.forEach(b=>{b.classList.remove('active','btn-primary','btn-warning','btn-success','btn-danger');b.classList.add('btn-outline-'+(b.dataset.filter==='all'?'secondary':b.dataset.filter==='Menunggu'?'warning':b.dataset.filter==='Disetujui'?'success':'danger'));});this.classList.add('active');this.classList.remove('btn-outline-secondary','btn-outline-warning','btn-outline-success','btn-outline-danger');const f=this.dataset.filter;this.classList.add(f==='all'?'btn-primary':f==='Menunggu'?'btn-warning':f==='Disetujui'?'btn-success':'btn-danger');apply();}));if(si)si.addEventListener('input',apply);})();
</script>
<?= $this->endSection() ?>
