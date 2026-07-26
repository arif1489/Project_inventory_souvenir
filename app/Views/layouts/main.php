<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - CV Souvenir Indonesia</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #10B981;
            --dark-sidebar: #ffb3b3;
            --dark-sidebar-hover: rgba(0, 0, 0, 0.05);
            --sidebar-text: #000000;
            --sidebar-text-muted: #4b5563;
            --sidebar-active-bg: rgba(0, 0, 0, 0.08);
            --sidebar-active-text: #000000;
            --sidebar-active-shadow: rgba(0, 0, 0, 0.03);
            --light: #f8fafc;
            --slate-300: #cbd5e1;
            --slate-400: #94a3b8;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
        }
        .wrapper { display: flex; width: 100%; align-items: stretch; }
        
        #sidebar { 
            min-width: 280px; 
            max-width: 280px; 
            background: var(--dark-sidebar);
            color: var(--sidebar-text);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            height: 100vh;
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
        }
        #sidebar.active { margin-left: -280px; }
        
        .sidebar-header {
            padding: 2rem 1.5rem;
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }
        .sidebar-header h4 {
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            font-size: 1.25rem;
            color: var(--sidebar-text);
        }
        .sidebar-header small {
            color: var(--sidebar-text-muted);
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        #sidebar ul.components { padding: 1.5rem 1rem; flex-grow: 1; overflow-y: auto; }
        
        .nav-label {
            color: var(--sidebar-text-muted);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 1.5rem 1rem 0.5rem;
            display: block;
        }

        #sidebar ul li a { 
            padding: 0.75rem 1rem; 
            font-size: 0.95rem; 
            display: flex;
            align-items: center;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: all 0.2s;
            border-radius: 0.6rem;
            margin-bottom: 0.25rem;
        }
        #sidebar ul li a i {
            width: 1.5rem;
            font-size: 1.1rem;
            margin-right: 0.75rem;
            opacity: 0.8;
            transition: all 0.2s;
        }
        #sidebar ul li a:hover { 
            color: var(--sidebar-text); 
            background: var(--dark-sidebar-hover);
        }
        #sidebar ul li a:hover i { opacity: 1; transform: scale(1.1); }
        
        #sidebar ul li.active > a { 
            color: var(--sidebar-active-text); 
            background: var(--sidebar-active-bg); 
            box-shadow: 0 4px 12px var(--sidebar-active-shadow);
            font-weight: 600;
        }
        #sidebar ul li.active > a i { opacity: 1; }

        #content { 
            width: 100%; 
            padding: 1.5rem 2.5rem; 
            min-height: 100vh; 
            transition: all 0.3s; 
        }
        .navbar { 
            padding: 1rem 1.5rem; 
            background: #fff; 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.05); 
            margin-bottom: 2rem;
        }
        .card { 
            border: none; 
            border-radius: 1rem; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.04); 
            overflow: hidden;
        }
        .btn-custom { border-radius: 0.5rem; font-weight: 600; padding: 0.5rem 1.25rem; }
        
        .modal-header { border-bottom: 1px solid var(--light); }
        .modal-footer { border-top: 1px solid var(--light); }

        /* Dashboard Styles */
        .card-title { font-weight: 700; color: #1e293b; letter-spacing: -0.2px; }
        .stat-card {
            border-radius: 1.25rem;
            color: white;
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 140px;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .stat-card h4 { 
            font-size: 0.85rem; 
            font-weight: 600; 
            opacity: 0.85; 
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stat-card h2 { font-size: 2.25rem; font-weight: 800; margin-bottom: 0; }
        .stat-icon {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 5rem;
            opacity: 0.15;
            transform: rotate(-15deg);
            transition: all 0.3s;
        }
        .stat-card:hover .stat-icon { transform: rotate(0deg) scale(1.1); opacity: 0.25; }

        /* Custom Table Styling in Cards */
        .card .table thead th {
            background-color: transparent;
            border-top: none;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--slate-400);
            padding: 1rem 1.25rem;
        }
        .card .table tbody td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .card .table tbody tr:last-child td { border-bottom: none; }

        /* Elegant Clock Widget */
        .clock-widget {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border: 1px solid rgba(99, 102, 241, 0.15);
            padding: 0.4rem 1.25rem 0.4rem 0.5rem;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03), inset 0 2px 0 rgba(255, 255, 255, 1);
            transition: all 0.3s ease;
        }
        .clock-icon-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            color: #fff;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.4);
            position: relative;
        }
        .analog-clock {
            position: relative;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #fff;
        }
        .clock-hand {
            position: absolute;
            bottom: 50%;
            left: 50%;
            transform-origin: bottom center;
            background: #fff;
            border-radius: 10px;
            transform: translateX(-50%) rotate(0deg);
        }
        .hour-hand { width: 2px; height: 5px; }
        .min-hand { width: 2px; height: 7px; }
        .sec-hand { width: 1px; height: 8px; background: #fca5a5; }
        .clock-center {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: #fff;
            transform: translate(-50%, -50%);
        }
        .clock-time {
            font-family: 'Inter', sans-serif;
            font-weight: 800;
            font-size: 1.05rem;
            line-height: 1;
            letter-spacing: 1px;
            background: linear-gradient(90deg, #1e293b, var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1px;
        }
        .clock-date {
            font-size: 0.68rem;
            font-weight: 600;
            color: var(--slate-400);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
         .logout-link {
            color: #ffffff !important;
            background: #e51919 !important;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px rgba(229, 25, 25, 0.2);
        }
        .logout-link i {
            color: #ffffff !important;
        }
        .logout-link:hover {
            color: #ffffff !important;
            background: #b91c1c !important;
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.3);
        }
        .logout-link:hover i {
            color: #ffffff !important;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-boxes me-2"></i> Inventory</h4>
            <small>CV Souvenir Indonesia</small>
        </div>

        <ul class="list-unstyled components">
            <span class="nav-label">Main</span>
            <li class="<?= ($title == 'Dashboard') ? 'active' : '' ?>">
                <a href="<?= base_url('dashboard') ?>"><i class="fas fa-columns me-2"></i> Dashboard</a>
            </li>
            
            <?php if(session()->get('role') == 'owner'): ?>
            <li class="<?= ($title == 'Manajemen User') ? 'active' : '' ?>">
                <a href="<?= base_url('user') ?>"><i class="fas fa-users-cog me-2"></i> Manajemen User</a>
            </li>
            <span class="nav-label">Laporan</span>
            <li class="<?= (in_array($title, ['Laporan Stok', 'Laporan Stok Barang'])) ? 'active' : '' ?>">
                <a href="<?= base_url('barang') ?>"><i class="fas fa-boxes me-2"></i> Laporan Stok</a>
            </li>
            <li class="<?= ($title == 'Laporan Barang Masuk') ? 'active' : '' ?>">
                <a href="<?= base_url('barang_masuk') ?>"><i class="fas fa-plus-circle me-2"></i> Laporan Barang Masuk</a>
            </li>
            <li class="<?= ($title == 'Laporan Barang Keluar') ? 'active' : '' ?>">
                <a href="<?= base_url('barang_keluar') ?>"><i class="fas fa-minus-circle me-2"></i> Laporan Barang Keluar</a>
            </li>
            <li class="<?= ($title == 'Laporan Permintaan' || $title == 'Laporan Permintaan Barang') ? 'active' : '' ?>">
                <a href="<?= base_url('permintaan') ?>"><i class="fas fa-clipboard-list me-2"></i> Laporan Permintaan</a>
            </li>
            <?php endif; ?>
            
            <?php if(session()->get('role') == 'admin'): ?>
            <span class="nav-label">Master Data</span>
            <li class="<?= (in_array($title, ['Master Data Produk', 'Kategori Barang', 'Data Warna', 'Jenis Bahan'])) ? 'active' : '' ?>">
                <a href="<?= base_url('masterdata') ?>"><i class="fas fa-database me-2"></i> Master Produk</a>
            </li>
            <li class="<?= ($title == 'Data Supplier') ? 'active' : '' ?>">
                <a href="<?= base_url('supplier') ?>"><i class="fas fa-truck me-2"></i> Data Supplier</a>
            </li>
            <?php endif; ?>

            <?php if(session()->get('role') != 'owner'): ?>
            <span class="nav-label">Inventory</span>
            <?php if(session()->get('role') == 'admin'): ?>
            <li class="<?= (in_array($title, ['Stok Barang', 'Data Stok', 'Data Barang'])) ? 'active' : '' ?>">
                <a href="<?= base_url('barang') ?>"><i class="fas fa-boxes me-2"></i> Stok Barang</a>
            </li>
            <?php endif; ?>
            
            <li class="<?= ($title == 'Permintaan Barang') ? 'active' : '' ?>">
                <a href="<?= base_url('permintaan') ?>"><i class="fas fa-clipboard-list me-2"></i> Permintaan</a>
            </li>

            <?php if(session()->get('role') == 'admin'): ?>
            <li class="<?= ($title == 'Barang Masuk') ? 'active' : '' ?>">
                <a href="<?= base_url('barang_masuk') ?>"><i class="fas fa-plus-circle me-2"></i> Barang Masuk</a>
            </li>
            <li class="<?= ($title == 'Barang Keluar') ? 'active' : '' ?>">
                <a href="<?= base_url('barang_keluar') ?>"><i class="fas fa-minus-circle me-2"></i> Barang Keluar</a>
            </li>
            <?php endif; ?>
            <?php endif; ?>

            <span class="nav-label">Logout</span>
            <li>
                <a href="<?= base_url('auth/logout') ?>" class="logout-link" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt me-2"></i> <span class="fw-semibold">Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <nav class="navbar navbar-expand-lg d-flex justify-content-between align-items-center">
            <button type="button" id="sidebarCollapse" class="btn btn-primary btn-custom" style="background: var(--primary); border: none;">
                <i class="fas fa-align-left"></i>
            </button>
            <div class="d-flex align-items-center">
                <div class="me-4 d-none d-md-flex align-items-center clock-widget">
                    <div class="clock-icon-wrapper me-3">
                        <div class="analog-clock">
                            <div class="clock-hand hour-hand" id="analogHour"></div>
                            <div class="clock-hand min-hand" id="analogMin"></div>
                            <div class="clock-hand sec-hand" id="analogSec"></div>
                            <div class="clock-center"></div>
                        </div>
                    </div>
                    <div class="d-flex flex-column justify-content-center">
                        <div id="liveClock" class="clock-time">--:--:--</div>
                        <div id="liveDate" class="clock-date">-</div>
                    </div>
                </div>
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php if(session()->get('foto_profil')): ?>
                            <img src="<?= base_url('uploads/profile/' . session()->get('foto_profil')) ?>" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover; border: 2px solid var(--primary);">
                        <?php else: ?>
                            <i class="fas fa-user-circle fs-4 me-2 align-middle"></i>
                        <?php endif; ?>
                        <?= session()->get('username') ?> (<?= ucfirst(session()->get('role')) ?>)
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="<?= base_url('profile') ?>"><i class="fas fa-user-edit me-2"></i> Edit Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#sidebarCollapse').on('click', function () {
            $('#sidebar').toggleClass('active');
        });
        $('.datatable').each(function() {
            // tabel-detail-stok is initialized in stok_barang.php with Buttons extension
            if (this.id === 'tabel-detail-stok') return;
            let defaultOrder = [[0, 'asc']];
            $(this).DataTable({
                order: defaultOrder
            });
        });

        function updateClock() {
            const now = new Date();
            const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            
            const clockEl = document.getElementById('liveClock');
            const dateEl = document.getElementById('liveDate');
            
            if (clockEl) clockEl.innerText = now.toLocaleTimeString('id-ID', timeOptions).replace(/\./g, ':');
            if (dateEl) dateEl.innerText = now.toLocaleDateString('id-ID', dateOptions);

            // Analog clock hands
            const hourEl = document.getElementById('analogHour');
            const minEl = document.getElementById('analogMin');
            const secEl = document.getElementById('analogSec');
            
            if (hourEl && minEl && secEl) {
                const hours = now.getHours();
                const minutes = now.getMinutes();
                const seconds = now.getSeconds();
                
                const hourDeg = (hours % 12) * 30 + (minutes * 0.5);
                const minDeg = minutes * 6 + (seconds * 0.1);
                const secDeg = seconds * 6;
                
                hourEl.style.transform = `translateX(-50%) rotate(${hourDeg}deg)`;
                minEl.style.transform = `translateX(-50%) rotate(${minDeg}deg)`;
                secEl.style.transform = `translateX(-50%) rotate(${secDeg}deg)`;
            }
        }
        setInterval(updateClock, 1000);
        updateClock();
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
