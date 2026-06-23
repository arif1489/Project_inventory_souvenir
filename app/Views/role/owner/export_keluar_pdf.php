<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Laporan Barang Keluar' ?> - CV Souvenir Indonesia</title>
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
        .footer { margin-top: 16px; font-size: 10px; color: #64748b; text-align: right; }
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
        <a href="javascript:window.close()" style="margin-left:10px;color:#64748b;font-size:12px;">← Tutup Halaman</a>
    </div>

    <div class="header">
        <h2><?= $title ?? 'Laporan Barang Keluar' ?></h2>
        <p>CV Souvenir Indonesia &nbsp;|&nbsp; Dicetak: <?= $tanggal ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Keluar</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Warna</th>
                <th>Bahan</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($keluar)): ?>
            <tr>
                <td colspan="9" style="text-align:center;color:#64748b;padding:12px;">Tidak ada data barang keluar untuk supplier ini.</td>
            </tr>
            <?php else: $no = 1; foreach($keluar as $k): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($k['tgl_keluar'])) ?></td>
                <td><strong><?= htmlspecialchars($k['kode_produk'] ?? '-') ?></strong></td>
                <td><?= htmlspecialchars($k['nama_barang'] ?? '-') ?></td>
                <td><?= htmlspecialchars($k['nama_warna'] ?? '-') ?></td>
                <td><?= htmlspecialchars(($k['nama_bahan'] ?? '-') . (!empty($k['warna_bahan']) ? ' (' . $k['warna_bahan'] . ')' : '')) ?></td>
                <td><strong style="color:#d97706">- <?= $k['jumlah_keluar'] ?></strong></td>
                <td><?= htmlspecialchars($k['satuan'] ?? 'pcs') ?></td>
                <td><?= htmlspecialchars($k['nama_supplier'] ?? '-') ?></td>
            </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>

    <div class="footer">
        Total <?= count($keluar) ?> baris data &nbsp;|&nbsp; CV Souvenir Indonesia &nbsp;|&nbsp; <?= date('d M Y') ?>
    </div>
</body>
</html>
