<?php

namespace App\Controllers;

use App\Models\Barang_keluarModel;
use App\Models\Master_dataModel;
use App\Models\Stok_barangModel;

class Barang_keluar extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin' && session()->get('role') != 'owner') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $keluarModel    = new Barang_keluarModel();
        $masterModel    = new Master_dataModel();
        $stokModel      = new Stok_barangModel();
        $supplierModel  = new \App\Models\SupplierModel();
        $isOwnerReport = session()->get('role') == 'owner';

        $historiModel  = new \App\Models\HistoriModel();

        $data = [
            'title'       => $isOwnerReport ? 'Laporan Barang Keluar' : 'Barang Keluar',
            'is_report'    => $isOwnerReport,
            'satuan_list' => array_values(array_unique(array_filter(array_column($masterModel->findAll(), 'satuan')))),
            'supplier'    => $supplierModel->findAll(),
            'keluar'      => $keluarModel
                ->select('barang_keluar.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, master_data.satuan, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan, supplier.nama_supplier')
                ->join('master_data', 'master_data.id_barang = barang_keluar.id_barang',           'left')
                ->join('warna',       'warna.id_warna = barang_keluar.id_warna',                   'left')
                ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = barang_keluar.id_jenis_bahan', 'left')
                ->join('supplier',    'supplier.id_supplier = barang_keluar.id_supplier',          'left')
                ->orderBy('tgl_keluar', 'DESC')
                ->findAll(),
            // List available stok entries for selection (exclude stock <= 0 for catat)
            'barang' => $stokModel
                ->select('stok_barang.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
                ->join('master_data', 'master_data.id_barang = stok_barang.id_barang',           'left')
                ->join('warna',       'warna.id_warna = stok_barang.id_warna',                   'left')
                ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = stok_barang.id_jenis_bahan', 'left')
                ->where('stok_barang.jumlah_stok >', 0)
                ->findAll(),
            // Pass all stocks (including 0 stock) for edit modal matching
            'all_barang' => $stokModel
                ->select('stok_barang.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
                ->join('master_data', 'master_data.id_barang = stok_barang.id_barang',           'left')
                ->join('warna',       'warna.id_warna = stok_barang.id_warna',                   'left')
                ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = stok_barang.id_jenis_bahan', 'left')
                ->findAll(),
            'histori'     => $historiModel->where('tipe_barang', 'Keluar')->orderBy('created_at', 'DESC')->findAll()
        ];
        $view = ($isOwnerReport) ? 'role/owner/laporan_barang_keluar' : 'role/admin/barang_keluar';
        return view($view, $data);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $keluarModel      = new Barang_keluarModel();
        $masterDataModel  = new Master_dataModel();

        // kunci_stok format: id_stok|id_barang|id_warna|id_jenis_bahan
        $kunci_stok = $this->request->getPost('kunci_stok');
        $parts      = explode('|', $kunci_stok);

        if (count($parts) < 4) {
            return redirect()->back()->with('error', 'Data stok tidak valid');
        }

        [$id_stok, $id_barang, $id_warna, $id_jenis_bahan] = $parts;

        $jumlah = (int) $this->request->getPost('jumlah_keluar');
        $satuan = $this->request->getPost('satuan');

        if ($satuan === '__custom__') {
            $satuan = $this->request->getPost('custom_satuan');
        }

        if (!empty($id_barang) && !empty($satuan)) {
            $masterDataModel->update($id_barang, ['satuan' => $satuan]);
        }

        $db = \Config\Database::connect();

        // Check current stok by primary key
        $stokRecord = $db->table('stok_barang')
            ->where('id_stok', (int) $id_stok)
            ->get()->getRowArray();

        if (!$stokRecord || $jumlah > $stokRecord['jumlah_stok']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi untuk dikeluarkan.');
        }

        $data = [
            'id_barang'      => $id_barang,
            'id_warna'       => $id_warna       ?: null,
            'id_jenis_bahan' => $id_jenis_bahan ?: null,
            'jumlah_keluar'  => $jumlah,
            'tgl_keluar'     => $this->request->getPost('tgl_keluar'),
            'id_user'        => session()->get('id_user')
        ];

        $db->transStart();

        // Insert to barang_keluar
        $keluarModel->insert($data);

        // Update stok by id_stok (primary key)
        $db->table('stok_barang')
            ->where('id_stok', (int) $id_stok)
            ->set('jumlah_stok', 'jumlah_stok - ' . $jumlah, false)
            ->update();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal mencatat barang keluar');
        }

        // Log the activity
        try {
            $prod = $masterDataModel->find($id_barang);
            $nama_prod = $prod ? $prod['nama_barang'] : $id_barang;
            $kode_prod = $prod ? $prod['kode_barang'] : '';
            
            $warnaName = '';
            if (!empty($id_warna)) {
                $w = $db->table('warna')->where('id_warna', $id_warna)->get()->getRowArray();
                if ($w) $warnaName = $w['nama_warna'];
            }
            $bahanName = '';
            if (!empty($id_jenis_bahan)) {
                $b = $db->table('jenis_bahan')->where('id_jenis_bahan', $id_jenis_bahan)->get()->getRowArray();
                if ($b) $bahanName = $b['nama_bahan'] . (!empty($b['warna_bahan']) ? ' [' . $b['warna_bahan'] . ']' : '');
            }

            $detail_log = "Mencatat barang keluar: " . $nama_prod . ($kode_prod ? " (" . $kode_prod . ")" : "")
                . ($warnaName ? " - Warna: " . $warnaName : "")
                . ($bahanName ? " - Bahan: " . $bahanName : "")
                . " sebanyak " . $jumlah . " " . ($satuan ?: 'pcs');

            $historiModel = new \App\Models\HistoriModel();
            $historiModel->insert([
                'tipe_barang' => 'Keluar',
                'aksi'        => 'Tambah',
                'detail'      => $detail_log,
                'nama_user'   => session()->get('username') ?: 'System',
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            // Ignore
        }

        return redirect()->to('/barang_keluar')->with('success', 'Barang keluar berhasil dicatat dan stok dikurangi');
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $keluarModel    = new Barang_keluarModel();
        $masterDataModel = new Master_dataModel();

        $old_keluar = $keluarModel->find($id);
        if (!$old_keluar) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // kunci_stok format: id_stok|id_barang|id_warna|id_jenis_bahan
        $kunci_stok = $this->request->getPost('kunci_stok');
        $parts      = explode('|', $kunci_stok);

        if (count($parts) < 4) {
            return redirect()->back()->with('error', 'Data stok tidak valid');
        }

        [$new_id_stok, $new_id_barang, $new_id_warna, $new_id_jenis_bahan] = $parts;

        $jumlah = (int) $this->request->getPost('jumlah_keluar');
        $satuan = $this->request->getPost('satuan');

        if ($satuan === '__custom__') {
            $satuan = $this->request->getPost('custom_satuan');
        }

        if (!empty($new_id_barang) && !empty($satuan)) {
            $masterDataModel->update($new_id_barang, ['satuan' => $satuan]);
        }

        $db = \Config\Database::connect();

        // 1. Temporarily revert the old outgoing stock so we know the true current available stock
        $old_stok = $db->table('stok_barang')
            ->where('id_barang', $old_keluar['id_barang'])
            ->where('id_warna', $old_keluar['id_warna'] ?: null)
            ->where('id_jenis_bahan', $old_keluar['id_jenis_bahan'] ?: null)
            ->get()->getRowArray();

        // 2. Fetch the target new stock record
        $new_stok = $db->table('stok_barang')
            ->where('id_stok', (int) $new_id_stok)
            ->get()->getRowArray();

        if (!$new_stok) {
            return redirect()->back()->with('error', 'Data stok target tidak ditemukan');
        }

        // Calculate available stock for target combination
        $available_stok = (int) $new_stok['jumlah_stok'];
        if ($old_stok && $old_stok['id_stok'] == $new_stok['id_stok']) {
            // If it's the same combination, the true available stock is current + old_keluar amount
            $available_stok += (int) $old_keluar['jumlah_keluar'];
        }

        if ($jumlah > $available_stok) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi untuk dikeluarkan. Stok tersedia (setelah dikoreksi): ' . $available_stok);
        }

        $db->transStart();

        // 3. Revert old stock subtraction
        if ($old_stok) {
            $db->table('stok_barang')
                ->where('id_stok', $old_stok['id_stok'])
                ->set('jumlah_stok', 'jumlah_stok + ' . $old_keluar['jumlah_keluar'], false)
                ->update();
        }

        // 4. Apply new stock subtraction
        $db->table('stok_barang')
            ->where('id_stok', (int) $new_id_stok)
            ->set('jumlah_stok', 'jumlah_stok - ' . $jumlah, false)
            ->update();

        // 5. Update barang_keluar record
        $data = [
            'id_barang'      => $new_id_barang,
            'id_warna'       => $new_id_warna       ?: null,
            'id_jenis_bahan' => $new_id_jenis_bahan ?: null,
            'jumlah_keluar'  => $jumlah,
            'tgl_keluar'     => $this->request->getPost('tgl_keluar'),
            'id_user'        => session()->get('id_user')
        ];
        $keluarModel->update($id, $data);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal memperbarui data barang keluar');
        }

        // Log the activity
        try {
            $old_prod = $masterDataModel->find($old_keluar['id_barang']);
            $old_nama = $old_prod ? $old_prod['nama_barang'] : $old_keluar['id_barang'];

            $new_prod = $masterDataModel->find($new_id_barang);
            $new_nama = $new_prod ? $new_prod['nama_barang'] : $new_id_barang;

            $warnaName = '';
            if (!empty($new_id_warna)) {
                $w = $db->table('warna')->where('id_warna', $new_id_warna)->get()->getRowArray();
                if ($w) $warnaName = $w['nama_warna'];
            }
            $bahanName = '';
            if (!empty($new_id_jenis_bahan)) {
                $b = $db->table('jenis_bahan')->where('id_jenis_bahan', $new_id_jenis_bahan)->get()->getRowArray();
                if ($b) $bahanName = $b['nama_bahan'] . (!empty($b['warna_bahan']) ? ' [' . $b['warna_bahan'] . ']' : '');
            }

            $detail_log = "Mengubah data barang keluar ID #{$id}: "
                . "Semula: " . $old_nama . " (" . $old_keluar['jumlah_keluar'] . " " . ($old_keluar['satuan'] ?: 'pcs') . ") "
                . "Menjadi: " . $new_nama . ($warnaName ? " - Warna: " . $warnaName : "") . ($bahanName ? " - Bahan: " . $bahanName : "") . " (" . $jumlah . " " . ($satuan ?: 'pcs') . ")";

            $historiModel = new \App\Models\HistoriModel();
            $historiModel->insert([
                'tipe_barang' => 'Keluar',
                'aksi'        => 'Edit',
                'detail'      => $detail_log,
                'nama_user'   => session()->get('username') ?: 'System',
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            // Ignore
        }

        return redirect()->to('/barang_keluar')->with('success', 'Data barang keluar berhasil diperbarui');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $keluarModel = new Barang_keluarModel();
        $old_keluar = $keluarModel->find($id);

        if (!$old_keluar) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Find corresponding stok_barang record
        $stokRecord = $db->table('stok_barang')
            ->where('id_barang', $old_keluar['id_barang'])
            ->where('id_warna', $old_keluar['id_warna'] ?: null)
            ->where('id_jenis_bahan', $old_keluar['id_jenis_bahan'] ?: null)
            ->get()->getRowArray();

        if ($stokRecord) {
            // Increment the stock (return the goods to stock)
            $db->table('stok_barang')
                ->where('id_stok', $stokRecord['id_stok'])
                ->set('jumlah_stok', 'jumlah_stok + ' . $old_keluar['jumlah_keluar'], false)
                ->update();
        }

        // Delete barang_keluar entry
        $keluarModel->delete($id);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menghapus data barang keluar');
        }

        // Log the activity
        try {
            $masterDataModel = new Master_dataModel();
            $prod = $masterDataModel->find($old_keluar['id_barang']);
            $nama_prod = $prod ? $prod['nama_barang'] : $old_keluar['id_barang'];

            $detail_log = "Menghapus data barang keluar: " . $nama_prod . " sebanyak " . $old_keluar['jumlah_keluar'] . " " . ($old_keluar['satuan'] ?: 'pcs');

            $historiModel = new \App\Models\HistoriModel();
            $historiModel->insert([
                'tipe_barang' => 'Keluar',
                'aksi'        => 'Hapus',
                'detail'      => $detail_log,
                'nama_user'   => session()->get('username') ?: 'System',
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            // Ignore
        }

        return redirect()->to('/barang_keluar')->with('success', 'Data barang keluar berhasil dihapus dan stok diperbarui');
    }

    public function exportPdf($supplier_id)
    {
        if (!in_array(session()->get('role'), ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $keluarModel = new Barang_keluarModel();
        $supplierModel = new \App\Models\SupplierModel();

        $query = $keluarModel
            ->select('barang_keluar.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, master_data.satuan, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan, supplier.nama_supplier')
            ->join('master_data', 'master_data.id_barang = barang_keluar.id_barang',           'left')
            ->join('warna',       'warna.id_warna = barang_keluar.id_warna',                   'left')
            ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = barang_keluar.id_jenis_bahan', 'left')
            ->join('supplier',    'supplier.id_supplier = barang_keluar.id_supplier',          'left')
            ->orderBy('tgl_keluar', 'DESC');

        if ($supplier_id !== 'all') {
            $query->where('barang_keluar.id_supplier', $supplier_id);
            $supplierName = $supplierModel->find($supplier_id)['nama_supplier'] ?? 'Unknown';
            $title = 'Laporan Barang Keluar - Supplier: ' . $supplierName;
        } else {
            $title = 'Laporan Barang Keluar - Semua Supplier';
        }

        $data = [
            'title'   => $title,
            'keluar'  => $query->findAll(),
            'tanggal' => date('d M Y, H:i')
        ];

        return view('role/owner/export_keluar_pdf', $data);
    }

    public function exportExcel($supplier_id)
    {
        if (!in_array(session()->get('role'), ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $keluarModel = new Barang_keluarModel();
        $supplierModel = new \App\Models\SupplierModel();

        $query = $keluarModel
            ->select('barang_keluar.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, master_data.satuan, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan, supplier.nama_supplier')
            ->join('master_data', 'master_data.id_barang = barang_keluar.id_barang',           'left')
            ->join('warna',       'warna.id_warna = barang_keluar.id_warna',                   'left')
            ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = barang_keluar.id_jenis_bahan', 'left')
            ->join('supplier',    'supplier.id_supplier = barang_keluar.id_supplier',          'left')
            ->orderBy('tgl_keluar', 'DESC');

        if ($supplier_id !== 'all') {
            $query->where('barang_keluar.id_supplier', $supplier_id);
            $supplierName = $supplierModel->find($supplier_id)['nama_supplier'] ?? 'Unknown';
            $filename = 'Barang_Keluar_' . str_replace(' ', '_', $supplierName) . '_' . date('d-m-Y') . '.csv';
        } else {
            $filename = 'Barang_Keluar_Semua_Supplier_' . date('d-m-Y') . '.csv';
        }

        $data = $query->findAll();

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        // BOM for Excel UTF-8 compliance
        fputs($output, "\xEF\xBB\xBF");

        // CSV Header
        fputcsv($output, ['No', 'Tanggal Keluar', 'Kode Barang', 'Nama Barang', 'Warna', 'Bahan', 'Jumlah', 'Satuan', 'Supplier'], ';');

        $no = 1;
        foreach ($data as $row) {
            $bahan = ($row['nama_bahan'] ?? '') . (!empty($row['warna_bahan']) ? ' [' . $row['warna_bahan'] . ']' : '');
            fputcsv($output, [
                $no++,
                date('d/m/Y', strtotime($row['tgl_keluar'])),
                $row['kode_produk'] ?? '-',
                $row['nama_barang'] ?? '-',
                $row['nama_warna'] ?? '-',
                $bahan ?: '-',
                $row['jumlah_keluar'],
                $row['satuan'] ?? 'pcs',
                $row['nama_supplier'] ?? '-'
            ], ';');
        }

        fclose($output);
        exit;
    }
}
