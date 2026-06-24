<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 fw-bold text-dark">Data Barang / Stok</h2>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-1"></i> Tambah Stok Barang</button>
        <div class="dropdown">
            <button class="btn btn-custom btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="fas fa-file-export me-1"></i> Export</button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item" id="btn-export-excel" href="<?= base_url('barang/export-excel') ?>"><i class="fas fa-file-excel me-2 text-success"></i> Export ke Excel (.csv)</a></li>
                <li><a class="dropdown-item" id="btn-export-pdf" href="<?= base_url('barang/export-pdf') ?>" target="_blank"><i class="fas fa-file-pdf me-2 text-danger"></i> Export ke PDF (Print)</a></li>
            </ul>
        </div>
    </div>
</div>

<style>.stat-card.clickable-card{cursor:pointer;transition:all .3s}.stat-card.clickable-card:hover{transform:translateY(-5px);box-shadow:0 12px 24px rgba(0,0,0,.15)}.cards-filtering .stat-card:not(.card-active){opacity:.5;transform:scale(.96)}.stat-card.card-active{opacity:1!important;transform:scale(1.03)!important;box-shadow:0 12px 24px rgba(0,0,0,.2)!important}</style>

<div class="row g-4 mb-5" id="cards-container">
    <div class="col-md-3"><div class="stat-card clickable-card" id="card-total-unit" style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);"><h4>Total Unit Stok</h4><h2><?= array_sum(array_column($barang, 'jumlah_stok')) ?></h2><i class="fas fa-cubes stat-icon"></i></div></div>
    <div class="col-md-3"><div class="stat-card clickable-card" id="card-total-varian" style="background:linear-gradient(135deg,#6366f1 0%,#4f46e5 100%);"><h4>Total Varian Stok</h4><h2><?= count($barang) ?></h2><i class="fas fa-boxes stat-icon"></i></div></div>
    <div class="col-md-3"><div class="stat-card clickable-card" id="card-menipis" style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);"><h4>Stok Menipis (≤ 10)</h4><h2><?= count(array_filter($barang, function($b){return $b['jumlah_stok']>0&&$b['jumlah_stok']<=10;})) ?></h2><i class="fas fa-exclamation-triangle stat-icon"></i></div></div>
    <div class="col-md-3"><div class="stat-card clickable-card" id="card-aman" style="background:linear-gradient(135deg,#14b8a6 0%,#0d9488 100%);"><h4>Stok Aman</h4><h2><?= count(array_filter($barang, function($b){return $b['jumlah_stok']>10;})) ?></h2><i class="fas fa-check-circle stat-icon"></i></div></div>
</div>

<div class="card shadow-sm border-0" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom-0 pt-3">
        <ul class="nav nav-tabs card-header-tabs" id="stokTab" role="tablist">
            <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#daftar" type="button"><i class="fas fa-list me-1"></i> Daftar Detail Stok</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#rekap" type="button"><i class="fas fa-truck-loading me-1"></i> Rekap Stok per Supplier</button></li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <div class="tab-pane fade show active" id="daftar">
                <div class="table-responsive">
                    <table class="table table-striped table-hover datatable align-middle w-100" id="tabel-detail-stok">
                        <thead class="table-light">
                            <tr><th>No</th><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th><th>Warna</th><th>Jenis Bahan</th><th>Stok</th><th>Terakhir Update</th><th class="text-center">Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($barang as $b): ?>
                            <tr data-stok="<?= $b['jumlah_stok'] ?>">
                                <td><?= $no++ ?></td><td><?= $b['kode_produk']??'-' ?></td><td class="fw-semibold"><?= $b['nama_barang']??'-' ?></td><td><?= $b['nama_kategori']??'-' ?></td><td><?= $b['nama_warna']??'-' ?></td>
                                <td><?= $b['nama_bahan']??'-' ?><?php if(!empty($b['warna_bahan'])): ?><br><small class="text-muted">(<?= $b['warna_bahan'] ?>)</small><?php endif; ?></td>
                                <td><?php if($b['jumlah_stok']>10): ?><span class="badge bg-success fs-6"><?= $b['jumlah_stok'] ?> <?= $b['satuan']??'pcs' ?></span><?php elseif($b['jumlah_stok']>0): ?><span class="badge bg-warning text-dark fs-6"><?= $b['jumlah_stok'] ?> <?= $b['satuan']??'pcs' ?></span><?php else: ?><span class="badge bg-danger fs-6"><?= $b['jumlah_stok'] ?> <?= $b['satuan']??'pcs' ?></span><?php endif; ?></td>
                                <td data-order="<?= !empty($b['last_updated'])?strtotime($b['last_updated']):0 ?>"><?= !empty($b['last_updated'])?date('d M Y H:i',strtotime($b['last_updated'])):'-' ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $b['id_stok'] ?>"><i class="fas fa-edit"></i></button>
                                    <a href="<?= base_url('barang/delete/'.$b['id_stok']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data stok ini?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="rekap">
                <div class="table-responsive">
                    <table class="table table-striped table-hover datatable align-middle w-100">
                        <thead class="table-light"><tr><th>No</th><th>Supplier</th><th>Kode Barang</th><th>Nama Barang</th><th>Warna</th><th>Jenis Bahan</th><th>Total Masuk</th><th>Stok Tersedia</th></tr></thead>
                        <tbody>
                            <?php $no=1; foreach($rekap_supplier as $rs): ?>
                            <tr>
                                <td><?= $no++ ?></td><td class="fw-semibold text-dark"><?= $rs['nama_supplier']??'-' ?></td><td><?= $rs['kode_produk']??'-' ?></td><td class="fw-semibold text-primary"><?= $rs['nama_barang']??'-' ?></td><td><?= $rs['nama_warna']??'-' ?></td>
                                <td><?= $rs['nama_bahan']??'-' ?><?php if(!empty($rs['warna_bahan'])): ?><br><small class="text-muted">(<?= $rs['warna_bahan'] ?>)</small><?php endif; ?></td>
                                <td><span class="badge bg-info fs-6"><?= $rs['total_masuk']??0 ?> <?= $rs['satuan']??'pcs' ?></span></td>
                                <td><?php $stok=$rs['jumlah_stok']??0; ?><?php if($stok>10): ?><span class="badge bg-success fs-6"><?= $stok ?> <?= $rs['satuan']??'pcs' ?></span><?php elseif($stok>0): ?><span class="badge bg-warning text-dark fs-6"><?= $stok ?> <?= $rs['satuan']??'pcs' ?></span><?php else: ?><span class="badge bg-danger fs-6"><?= $stok ?> <?= $rs['satuan']??'pcs' ?></span><?php endif; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content"><form action="<?= base_url('barang/store') ?>" method="post">
        <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Entri Stok Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Master Produk</label><select id="addProdukSelect" name="id_barang" class="form-select" required onchange="updateCategoryField(this,'addProdukKategori')"><option value="">Pilih Produk (Master Data)</option><?php foreach($master_data as $md): ?><option value="<?= $md['id_barang'] ?>" data-satuan="<?= htmlspecialchars($md['satuan']??'') ?>">[<?= $md['kode_barang']??'' ?>] <?= $md['nama_barang'] ?><?= !empty($md['satuan'])?' — '.$md['satuan']:'' ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Kategori</label><select id="addProdukKategori" name="id_kategori" class="form-select"><option value="">Pilih Kategori</option><?php foreach($kategori as $cat): ?><option value="<?= $cat['id_kategori'] ?>"><?= $cat['nama_kategori'] ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Warna <small class="text-muted">(opsional)</small></label><select name="id_warna" class="form-select"><option value="">— Tanpa Warna —</option><?php foreach($warna as $w): ?><option value="<?= $w['id_warna'] ?>"><?= $w['nama_warna'] ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Jenis Bahan <small class="text-muted">(opsional)</small></label><select name="id_jenis_bahan" class="form-select"><option value="">— Tanpa Bahan —</option><?php foreach($jenis_bahan as $jb): ?><option value="<?= $jb['id_jenis_bahan'] ?>"><?= $jb['nama_bahan'] ?><?= !empty($jb['warna_bahan'])?' ('.$jb['warna_bahan'].')':'' ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Jumlah Stok Fisik Awal</label><input type="number" class="form-control" name="jumlah_stok" min="0" value="0" required></div>
            <div class="mb-3"><label class="form-label">Satuan</label><select name="satuan" class="form-select" id="addSatuanSelect" onchange="toggleAddCustomSatuan(this,'addstok')"><option value="">Pilih Satuan</option><?php foreach($satuan_list as $satuan): ?><option value="<?= $satuan ?>"><?= $satuan ?></option><?php endforeach; ?><option value="__custom__">— Tambah Satuan Baru —</option></select></div>
            <div class="mb-3" id="addstokCustomSatuanDiv" style="display:none;"><label class="form-label">Satuan Baru</label><input type="text" class="form-control" name="custom_satuan" id="addstokCustomSatuan" placeholder="Masukkan satuan baru"></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form></div></div>
</div>

<!-- Edit Modals -->
<?php foreach($barang as $b): ?>
<div class="modal fade" id="editModal<?= $b['id_stok'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content"><form action="<?= base_url('barang/update/'.$b['id_stok']) ?>" method="post">
        <div class="modal-header"><h5 class="modal-title fw-bold">Edit Stok Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Master Produk</label><select id="editProdukSelect<?= $b['id_stok'] ?>" name="id_barang" class="form-select" required onchange="updateCategoryField(this,'editProdukKategori<?= $b['id_stok'] ?>')"><option value="">Pilih Produk</option><?php foreach($master_data as $md): ?><option value="<?= $md['id_barang'] ?>" data-satuan="<?= htmlspecialchars($md['satuan']??'') ?>" <?= ($md['id_barang']==$b['id_barang'])?'selected':'' ?>>[<?= $md['kode_barang']??'' ?>] <?= $md['nama_barang'] ?><?= !empty($md['satuan'])?' — '.$md['satuan']:'' ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Kategori</label><select id="editProdukKategori<?= $b['id_stok'] ?>" name="id_kategori" class="form-select"><option value="">Pilih Kategori</option><?php foreach($kategori as $cat): ?><option value="<?= $cat['id_kategori'] ?>" <?= ($cat['id_kategori']==($b['id_kategori']??''))?'selected':'' ?>><?= $cat['nama_kategori'] ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Warna <small class="text-muted">(opsional)</small></label><select name="id_warna" class="form-select"><option value="">— Tanpa Warna —</option><?php foreach($warna as $w): ?><option value="<?= $w['id_warna'] ?>" <?= ($w['id_warna']==$b['id_warna'])?'selected':'' ?>><?= $w['nama_warna'] ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Jenis Bahan <small class="text-muted">(opsional)</small></label><select name="id_jenis_bahan" class="form-select"><option value="">— Tanpa Bahan —</option><?php foreach($jenis_bahan as $jb): ?><option value="<?= $jb['id_jenis_bahan'] ?>" <?= ($jb['id_jenis_bahan']==$b['id_jenis_bahan'])?'selected':'' ?>><?= $jb['nama_bahan'] ?><?= !empty($jb['warna_bahan'])?' ('.$jb['warna_bahan'].')':'' ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Jumlah Stok Fisik</label><input type="number" class="form-control" name="jumlah_stok" value="<?= $b['jumlah_stok'] ?>" min="0" required></div>
            <div class="mb-3"><label class="form-label">Satuan</label><select name="satuan" class="form-select" id="editSatuanSelect<?= $b['id_stok'] ?>" onchange="toggleAddCustomSatuan(this,'editstok<?= $b['id_stok'] ?>')"><option value="">Pilih Satuan</option><?php foreach($satuan_list as $satuan): ?><option value="<?= $satuan ?>" <?= (($b['satuan']??'')==$satuan)?'selected':'' ?>><?= $satuan ?></option><?php endforeach; ?><?php if(!empty($b['satuan'])&&!in_array($b['satuan'],$satuan_list)): ?><option value="<?= $b['satuan'] ?>" selected><?= $b['satuan'] ?></option><?php endif; ?><option value="__custom__">— Tambah Satuan Baru —</option></select></div>
            <div class="mb-3" id="editstok<?= $b['id_stok'] ?>CustomSatuanDiv" style="display:none;"><label class="form-label">Satuan Baru</label><input type="text" class="form-control" name="custom_satuan" id="editstok<?= $b['id_stok'] ?>CustomSatuan" placeholder="Masukkan satuan baru"></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
    </form></div></div>
</div>
<?php endforeach; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const productCategoryMap = <?= json_encode(array_reduce($master_data, function($c,$i){$c[$i['id_barang']]=$i['id_kategori']??'';return $c;},[]),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;
function updateCategoryField(el, tid) { const t=document.getElementById(tid); const cid=productCategoryMap[el.value]||''; if(t) t.value=cid; const opt=el.options[el.selectedIndex]; const sat=opt?(opt.getAttribute('data-satuan')||''):''; const form=el.closest('form'); if(!form||!sat) return; const ss=form.querySelector('select[name="satuan"]'); if(!ss) return; let m=false; for(let i=0;i<ss.options.length;i++){if(ss.options[i].value===sat){ss.selectedIndex=i;m=true;break;}} if(!m&&sat){const px=ss.id.replace('SatuanSelect','stok');ss.value='__custom__';toggleAddCustomSatuan(ss,px);const ci=form.querySelector('input[name="custom_satuan"]');if(ci) ci.value=sat;} }
function toggleAddCustomSatuan(el, px) { const d=document.getElementById(px+'CustomSatuanDiv'),i=document.getElementById(px+'CustomSatuan'); if(!d||!i) return; if(el.value==='__custom__'){d.style.display='block';i.required=true;}else{d.style.display='none';i.required=false;i.value='';} }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script>
$(document).ready(function() {
    const nowStr = new Date().toLocaleDateString('id-ID',{day:'2-digit',month:'2-digit',year:'numeric'}).replace(/\//g,'-');
    const dtStok = $('#tabel-detail-stok').DataTable({ order:[[7,'desc']], dom:"<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>", buttons:[{extend:'excelHtml5',className:'d-none',title:'Data Stok Barang - CV Souvenir Indonesia',filename:'Stok_Barang_'+nowStr,exportOptions:{columns:[0,1,2,3,4,5,6,7]}},{extend:'pdfHtml5',className:'d-none',title:'Data Stok Barang - CV Souvenir Indonesia',filename:'Stok_Barang_'+nowStr,orientation:'landscape',pageSize:'A4',exportOptions:{columns:[0,1,2,3,4,5,6,7]},customize:function(doc){doc.styles.tableHeader.fillColor='#6366f1';doc.styles.tableHeader.color='#ffffff';doc.defaultStyle.fontSize=9;}}] });
    const baseExcelUrl = "<?= base_url('barang/export-excel') ?>";
    const basePdfUrl = "<?= base_url('barang/export-pdf') ?>";
    
    let cf='all'; const cc=document.getElementById('cards-container');
    $.fn.dataTable.ext.search.push(function(s,d,di){if(s.nTable.id!=='tabel-detail-stok') return true; const stok=parseInt($(s.aoData[di].nTr).attr('data-stok'))||0; if(cf==='menipis') return stok<=10; if(cf==='aman') return stok>10; return true;});
    function applyFilter(ft,ac){
        document.querySelectorAll('.clickable-card').forEach(c=>c.classList.remove('card-active'));
        if(cf===ft){
            cf='all';
            if(cc) cc.classList.remove('cards-filtering');
        }else{
            cf=ft;
            if(ac) ac.classList.add('card-active');
            if(cc) cc.classList.add('cards-filtering');
        }
        dtStok.draw();
        
        // Update export URLs
        const excelBtn = document.getElementById('btn-export-excel');
        const pdfBtn = document.getElementById('btn-export-pdf');
        if (excelBtn) {
            excelBtn.href = cf === 'all' ? baseExcelUrl : baseExcelUrl + '?filter=' + cf;
        }
        if (pdfBtn) {
            pdfBtn.href = cf === 'all' ? basePdfUrl : basePdfUrl + '?filter=' + cf;
        }
    }
    const cm=document.getElementById('card-menipis'),ca=document.getElementById('card-aman'),cu=document.getElementById('card-total-unit'),cv=document.getElementById('card-total-varian');
    if(cm) cm.addEventListener('click',()=>applyFilter('menipis',cm)); if(ca) ca.addEventListener('click',()=>applyFilter('aman',ca)); if(cu) cu.addEventListener('click',()=>applyFilter('all',null)); if(cv) cv.addEventListener('click',()=>applyFilter('all',null));
    
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.get('filter') === 'menipis' && cm) {
        applyFilter('menipis', cm);
    }
    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(t=>t.addEventListener('shown.bs.tab',function(){dtStok.columns.adjust();}));
});
</script>
<?= $this->endSection() ?>
