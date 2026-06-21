<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h2 class="h3 fw-bold text-dark">Master Data Produk &amp; Material</h2>
    <p class="text-muted">Kelola data produk, kategori, warna, dan jenis bahan</p>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white pt-3">
        <ul class="nav nav-tabs card-header-tabs" id="masterTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link <?= $active_tab == 'produk' ? 'active' : '' ?> fw-semibold" id="produk-tab" data-bs-toggle="tab" data-bs-target="#produk" type="button" role="tab">
                    <i class="fas fa-box me-1"></i> Data Produk
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= $active_tab == 'kategori' ? 'active' : '' ?> fw-semibold" id="kategori-tab" data-bs-toggle="tab" data-bs-target="#kategori" type="button" role="tab">
                    <i class="fas fa-tags me-1"></i> Kategori
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= $active_tab == 'warna' ? 'active' : '' ?> fw-semibold" id="warna-tab" data-bs-toggle="tab" data-bs-target="#warna" type="button" role="tab">
                    <i class="fas fa-palette me-1"></i> Warna
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= $active_tab == 'bahan' ? 'active' : '' ?> fw-semibold" id="bahan-tab" data-bs-toggle="tab" data-bs-target="#bahan" type="button" role="tab">
                    <i class="fas fa-layer-group me-1"></i> Jenis Bahan
                </button>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="masterTabContent">

            <!-- Tab Produk -->
            <div class="tab-pane fade <?= $active_tab == 'produk' ? 'show active' : '' ?>" id="produk" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Daftar Produk</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProdukModal">
                        <i class="fas fa-plus me-1"></i> Tambah Produk
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover datatable align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($master_data as $m): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $m['kode_barang'] ?></td>
                                <td class="fw-semibold text-primary"><?= $m['nama_barang'] ?></td>
                                <td><?= $m['nama_kategori'] ?? '-' ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $m['satuan'] ?? 'pcs' ?></span></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editProdukModal<?= $m['id_barang'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?= base_url('masterdata/delete/'.$m['id_barang']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Kategori -->
            <div class="tab-pane fade <?= $active_tab == 'kategori' ? 'show active' : '' ?>" id="kategori" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Kategori Barang</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addKategoriModal">
                        <i class="fas fa-plus me-1"></i> Tambah Kategori
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover datatable align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Kategori</th>
                                <th>Nama Kategori</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($kategori as $k): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge bg-secondary"><?= $k['id_kategori'] ?></span></td>
                                <td class="fw-semibold"><?= $k['nama_kategori'] ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editKategoriModal<?= preg_replace('/[^a-zA-Z0-9]/', '', $k['id_kategori']) ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?= base_url('kategori/delete/'.$k['id_kategori']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Warna -->
            <div class="tab-pane fade <?= $active_tab == 'warna' ? 'show active' : '' ?>" id="warna" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Data Warna</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addWarnaModal">
                        <i class="fas fa-plus me-1"></i> Tambah Warna
                    </button>
                </div>
                <div class="table-responsive col-md-8">
                    <table class="table table-hover datatable align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Warna</th>
                                <th>Nama Warna</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($warna as $w): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge bg-secondary"><?= $w['id_warna'] ?></span></td>
                                <td class="fw-semibold"><?= $w['nama_warna'] ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editWarnaModal<?= $w['id_warna'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?= base_url('warna/delete/'.$w['id_warna']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Jenis Bahan -->
            <div class="tab-pane fade <?= $active_tab == 'bahan' ? 'show active' : '' ?>" id="bahan" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Jenis Bahan</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addBahanModal">
                        <i class="fas fa-plus me-1"></i> Tambah Jenis Bahan
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover datatable align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Bahan</th>
                                <th>Nama Bahan</th>
                                <th>Warna Bahan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($jenis_bahan as $j): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge bg-secondary"><?= $j['id_jenis_bahan'] ?></span></td>
                                <td class="fw-semibold"><?= $j['nama_bahan'] ?></td>
                                <td><?= $j['warna_bahan'] ?? '-' ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editBahanModal<?= preg_replace('/[^a-zA-Z0-9]/', '', $j['id_jenis_bahan']) ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?= base_url('jenis_bahan/delete/'.$j['id_jenis_bahan']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus data ini?')">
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

<!-- ================= MODALS PRODUK ================= -->
<div class="modal fade" id="addProdukModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('masterdata/store') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Kode Barang</label>
                        <input type="text" class="form-control" name="kode_barang" placeholder="Contoh: ZPR-005" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Nama Barang</label>
                        <input type="text" class="form-control" name="nama_barang" placeholder="Masukkan nama barang..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Kategori <small class="text-muted">(opsional)</small></label>
                        <select name="id_kategori" class="form-select">
                            <option value="">— Pilih Kategori —</option>
                            <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Satuan</label>
                        <select name="satuan" class="form-select">
                            <option value="pcs">pcs</option>
                            <option value="roll">roll</option>
                            <option value="meter">meter</option>
                            <option value="pak">pak</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach($master_data as $m): ?>
<div class="modal fade" id="editProdukModal<?= $m['id_barang'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('masterdata/update/'.$m['id_barang']) ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Kode Barang</label>
                        <input type="text" class="form-control" name="kode_barang" value="<?= $m['kode_barang'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Nama Barang</label>
                        <input type="text" class="form-control" name="nama_barang" value="<?= $m['nama_barang'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Kategori</label>
                        <select name="id_kategori" class="form-select">
                            <option value="">— Tanpa Kategori —</option>
                            <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id_kategori'] ?>" <?= ($k['id_kategori'] == $m['id_kategori']) ? 'selected' : '' ?>><?= $k['nama_kategori'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Satuan</label>
                        <select name="satuan" class="form-select">
                            <option value="pcs" <?= (($m['satuan'] ?? 'pcs') == 'pcs') ? 'selected' : '' ?>>pcs</option>
                            <option value="roll" <?= (($m['satuan'] ?? '') == 'roll') ? 'selected' : '' ?>>roll</option>
                            <option value="meter" <?= (($m['satuan'] ?? '') == 'meter') ? 'selected' : '' ?>>meter</option>
                            <option value="pak" <?= (($m['satuan'] ?? '') == 'pak') ? 'selected' : '' ?>>pak</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- ================= MODALS KATEGORI ================= -->
<div class="modal fade" id="addKategoriModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('kategori/store') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">ID Kategori</label>
                        <input type="text" class="form-control" name="id_kategori" placeholder="Contoh: KTG010" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama_kategori" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach($kategori as $k):
    $safeId = preg_replace('/[^a-zA-Z0-9]/', '', $k['id_kategori']);
?>
<div class="modal fade" id="editKategoriModal<?= $safeId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('kategori/update/'.$k['id_kategori']) ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">ID Kategori</label>
                        <input type="text" class="form-control bg-light" value="<?= $k['id_kategori'] ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama_kategori" value="<?= $k['nama_kategori'] ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- ================= MODALS WARNA ================= -->
<div class="modal fade" id="addWarnaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('warna/store') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Warna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">ID Warna</label>
                        <input type="text" class="form-control" name="id_warna" placeholder="Contoh: WRN-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Nama Warna</label>
                        <input type="text" class="form-control" name="nama_warna" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach($warna as $w): ?>
<div class="modal fade" id="editWarnaModal<?= $w['id_warna'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('warna/update/'.$w['id_warna']) ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Warna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">ID Warna</label>
                        <input type="text" class="form-control bg-light" value="<?= $w['id_warna'] ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Nama Warna</label>
                        <input type="text" class="form-control" name="nama_warna" value="<?= $w['nama_warna'] ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- ================= MODALS BAHAN ================= -->
<div class="modal fade" id="addBahanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('jenis_bahan/store') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Jenis Bahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">ID Jenis Bahan</label>
                        <input type="text" class="form-control" name="id_jenis_bahan" placeholder="Contoh: JNS-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Nama Bahan</label>
                        <input type="text" class="form-control" name="nama_bahan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Warna Bahan</label>
                        <input type="text" class="form-control" name="warna_bahan" placeholder="Contoh: Merah, Biru...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach($jenis_bahan as $j):
    $safeId = preg_replace('/[^a-zA-Z0-9]/', '', $j['id_jenis_bahan']);
?>
<div class="modal fade" id="editBahanModal<?= $safeId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('jenis_bahan/update/'.$j['id_jenis_bahan']) ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Jenis Bahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">ID Jenis Bahan</label>
                        <input type="text" class="form-control bg-light" value="<?= $j['id_jenis_bahan'] ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Nama Bahan</label>
                        <input type="text" class="form-control" name="nama_bahan" value="<?= $j['nama_bahan'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold">Warna Bahan</label>
                        <input type="text" class="form-control" name="warna_bahan" value="<?= $j['warna_bahan'] ?? '' ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?= $this->endSection() ?>
