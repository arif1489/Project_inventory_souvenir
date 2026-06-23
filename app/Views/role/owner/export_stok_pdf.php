<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Laporan Stok Barang' ?> - CV Souvenir Indonesia</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1e293b; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #6366f1; padding-bottom: 12px; }
        .header h2 { font-size: 16px; font-weight: bold; color: #6366f1; }
        .header p  { font-size: 11px; color: #64748b; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead th {
            background-color: #6366f1;
            color: #fff;
            padding: 7px 8px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tbody tr:nth-child(even) { background-color: #f8fafc; }
        tbody td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        .badge-aman    { background:#dcfce7; color:#166534; padding:2px 7px; border-radius:10px; font-weight:600; }
        .badge-menipis { background:#fef9c3; color:#854d0e; padding:2px 7px; border-radius:10px; font-weight:600; }
        .badge-habis   { background:#fee2e2; color:#991b1b; padding:2px 7px; border-radius:10px; font-weight:600; }
        .footer { margin-top: 16px; font-size: 10px; color: #64748b; text-align: right; }
        .summary { display: flex; gap: 20px; margin-bottom: 14px; }
        .summary div { background: #f1f5f9; border-left: 3px solid #6366f1; padding: 6px 12px; border-radius: 4px; }
        .summary div strong { display: block; font-size: 16px; }
        @media print {
            body { padding: 10px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:16px;">
        <button onclick="window.print()" style="background:#6366f1;color:#fff;border:none;padding:8px 20px;border-radius:6px;font-size:13px;cursor:pointer;font-weight:600;">
            🖨️ Cetak / Simpan PDF
        </button>
        <a href="javascript:history.back()" style="margin-left:10px;color:#64748b;font-size:12px;">← Kembali</a>
    </div>

    <div class="header">
        <h2><?= $title ?? 'Laporan Data Stok Barang' ?></h2>
        <p>CV Souvenir Indonesia &nbsp;|&nbsp; Dicetak: <?= $tanggal ?></p>
    </div>

    <?php
        $total   = count($barang);
        $aman    = count(array_filter($barang, fn($b) => ($b['jumlah_stok'] ?? 0) > 10));
        $menipis = count(array_filter($barang, fn($b) => ($b['jumlah_stok'] ?? 0) > 0 && ($b['jumlah_stok'] ?? 0) <= 10));
        $habis   = count(array_filter($barang, fn($b) => ($b['jumlah_stok'] ?? 0) <= 0));
    ?>
    <div class="summary">
        <div><strong><?= $total ?></strong>Total Varian</div>
        <div><strong style="color:#166534"><?= $aman ?></strong>Stok Aman</div>
        <div><strong style="color:#854d0e"><?= $menipis ?></strong>Stok Menipis</div>
        <div><strong style="color:#991b1b"><?= $habis ?></strong>Stok Habis</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Warna</th>
                <th>Bahan</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Status</th>
                <th>Terakhir Update</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($barang as $b): ?>
            <?php
                $stok = (int)($b['jumlah_stok'] ?? 0);
                if ($stok <= 0)   { $statusClass = 'badge-habis';   $statusText = 'Habis'; }
                elseif ($stok <= 10) { $statusClass = 'badge-menipis'; $statusText = 'Menipis'; }
                else              { $statusClass = 'badge-aman';    $statusText = 'Aman'; }
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><strong><?= htmlspecialchars($b['kode_produk'] ?? '-') ?></strong></td>
                <td><?= htmlspecialchars($b['nama_barang'] ?? '-') ?></td>
                <td><?= htmlspecialchars($b['nama_kategori'] ?? '-') ?></td>
                <td><?= htmlspecialchars($b['nama_warna'] ?? '-') ?></td>
                <td><?= htmlspecialchars(($b['nama_bahan'] ?? '-') . (!empty($b['warna_bahan']) ? ' (' . $b['warna_bahan'] . ')' : '')) ?></td>
                <td><strong><?= $stok ?></strong></td>
                <td><?= htmlspecialchars($b['satuan'] ?? '-') ?></td>
                <td><span class="<?= $statusClass ?>"><?= $statusText ?></span></td>
                <td><?= !empty($b['last_updated']) ? date('d/m/Y H:i', strtotime($b['last_updated'])) : '-' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Total <?= $total ?> varian produk &nbsp;|&nbsp; CV Souvenir Indonesia &nbsp;|&nbsp; <?= $tanggal ?>
    </div>

    <script>
        // Auto print when opened (optional — comment out if you don't want auto-print)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
