<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h3 fw-bold text-dark">Laporan Stok Barang</h2>
        <small class="text-muted">Laporan untuk Owner - View Only</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <div class="dropdown">
            <button class="btn btn-custom btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="fas fa-file-export me-1"></i> Export</button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item" id="btn-export-excel" href="<?= base_url('barang/export-excel') ?>"><i class="fas fa-file-excel me-2 text-success"></i> Export ke Excel (.csv)</a></li>
                <li><a class="dropdown-item" id="btn-export-pdf" href="<?= base_url('barang/export-pdf') ?>" target="_blank"><i class="fas fa-file-pdf me-2 text-danger"></i> Export ke PDF (Print)</a></li>
            </ul>
        </div>
    </div>
</div>
<style>.stat-card.clickable-card{cursor:pointer;transition:all .3s}.stat-card.clickable-card:hover{transform:translateY(-5px);box-shadow:0 12px 24px rgba(0,0,0,0.15)}.cards-filtering .stat-card:not(.card-active){opacity:.5;transform:scale(.96)}.stat-card.card-active{opacity:1!important;transform:scale(1.03)!important;box-shadow:0 12px 24px rgba(0,0,0,.2)!important}</style>

<div class="row g-4 mb-5" id="cards-container">
    <div class="col-md-3"><div class="stat-card clickable-card" id="card-total-unit" style="background:linear-gradient(135deg,#10b981 0%,#059669 100%);"><h4>Total Unit Stok</h4><h2><?= array_sum(array_column($barang, 'jumlah_stok')) ?></h2><i class="fas fa-cubes stat-icon"></i></div></div>
    <div class="col-md-3"><div class="stat-card clickable-card" id="card-total-varian" style="background:linear-gradient(135deg,#6366f1 0%,#4f46e5 100%);"><h4>Total Varian Stok</h4><h2><?= count($barang) ?></h2><i class="fas fa-boxes stat-icon"></i></div></div>
    <div class="col-md-3"><div class="stat-card clickable-card" id="card-menipis" style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);"><h4>Stok Menipis (≤ 10)</h4><h2><?= count(array_filter($barang, function($b){return $b['jumlah_stok']>0&&$b['jumlah_stok']<=10;})) ?></h2><i class="fas fa-exclamation-triangle stat-icon"></i></div></div>
    <div class="col-md-3"><div class="stat-card clickable-card" id="card-aman" style="background:linear-gradient(135deg,#14b8a6 0%,#0d9488 100%);"><h4>Stok Aman</h4><h2><?= count(array_filter($barang, function($b){return $b['jumlah_stok']>10;})) ?></h2><i class="fas fa-check-circle stat-icon"></i></div></div>
</div>

<div class="card shadow-sm border-0" style="border-radius:12px;">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover datatable align-middle w-100" id="tabel-detail-stok">
                <thead class="table-light">
                    <tr><th>No</th><th>Kode Barang</th><th>Nama Barang</th><th>Kategori</th><th>Warna</th><th>Bahan</th><th>Stok</th><th>Terakhir Update</th></tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($barang as $b): ?>
                    <tr data-stok="<?= $b['jumlah_stok'] ?>">
                        <td><?= $no++ ?></td><td><?= $b['kode_produk']??'-' ?></td><td class="fw-semibold"><?= $b['nama_barang']??'-' ?></td><td><?= $b['nama_kategori']??'-' ?></td><td><?= $b['nama_warna']??'-' ?></td>
                        <td><?= $b['nama_bahan']??'-' ?><?php if(!empty($b['warna_bahan'])): ?><br><small class="text-muted">(<?= $b['warna_bahan'] ?>)</small><?php endif; ?></td>
                        <td><?php if($b['jumlah_stok']>10): ?><span class="badge bg-success fs-6"><?= $b['jumlah_stok'] ?> <?= $b['satuan']??'pcs' ?></span><?php elseif($b['jumlah_stok']>0): ?><span class="badge bg-warning text-dark fs-6"><?= $b['jumlah_stok'] ?> <?= $b['satuan']??'pcs' ?></span><?php else: ?><span class="badge bg-danger fs-6"><?= $b['jumlah_stok'] ?> <?= $b['satuan']??'pcs' ?></span><?php endif; ?></td>
                        <td data-order="<?= !empty($b['last_updated'])?strtotime($b['last_updated']):0 ?>"><?= !empty($b['last_updated'])?date('d M Y H:i',strtotime($b['last_updated'])):'-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script>
$(document).ready(function() {
    const nowStr = new Date().toLocaleDateString('id-ID',{day:'2-digit',month:'2-digit',year:'numeric'}).replace(/\//g,'-');
    const dtStok = $('#tabel-detail-stok').DataTable({ order:[[2,'asc']], dom:"<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>", buttons:[{extend:'excelHtml5',className:'d-none',title:'Laporan Stok Barang - CV Souvenir Indonesia',filename:'Stok_Barang_'+nowStr,exportOptions:{columns:[0,1,2,3,4,5,6,7]}},{extend:'pdfHtml5',className:'d-none',title:'Laporan Stok Barang - CV Souvenir Indonesia',filename:'Stok_Barang_'+nowStr,orientation:'landscape',pageSize:'A4',exportOptions:{columns:[0,1,2,3,4,5,6,7]}}] });
    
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
});
</script>
<?= $this->endSection() ?>
