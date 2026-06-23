<?php

namespace App\Controllers;

use App\Models\Barang_masukModel;
use App\Models\Master_dataModel;
use App\Models\Stok_barangModel;
use App\Models\SupplierModel;

class Barang_masuk extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin' && session()->get('role') != 'owner') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $masukModel    = new Barang_masukModel();
        $masterModel   = new Master_dataModel();
        $stokModel     = new Stok_barangModel();
        $supplierModel = new SupplierModel();
        $isOwnerReport = session()->get('role') == 'owner';

        $historiModel  = new \App\Models\HistoriModel();

        $data = [
            'title'       => $isOwnerReport ? 'Laporan Barang Masuk' : 'Barang Masuk',
            'is_report'    => $isOwnerReport,
            'supplier'    => $supplierModel->findAll(),
            'satuan_list' => array_values(array_unique(array_filter(array_column($masterModel->findAll(), 'satuan')))),
            'masuk'       => $masukModel
                ->select('barang_masuk.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, master_data.satuan, supplier.nama_supplier, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
                ->join('master_data', 'master_data.id_barang = barang_masuk.id_barang', 'left')
                ->join('supplier',    'supplier.id_supplier = barang_masuk.id_supplier', 'left')
                ->join('warna',       'warna.id_warna = barang_masuk.id_warna', 'left')
                ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = barang_masuk.id_jenis_bahan', 'left')
                ->orderBy('tgl_masuk', 'DESC')
                ->findAll(),
            // List available stok entries for selection
            'barang' => $stokModel
                ->select('stok_barang.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
                ->join('master_data', 'master_data.id_barang = stok_barang.id_barang',           'left')
                ->join('warna',       'warna.id_warna = stok_barang.id_warna',                   'left')
                ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = stok_barang.id_jenis_bahan', 'left')
                ->findAll(),
            'histori'     => $historiModel->where('tipe_barang', 'Masuk')->orderBy('created_at', 'DESC')->findAll()
        ];
        $view = ($isOwnerReport) ? 'role/owner/laporan_barang_masuk' : 'role/admin/barang_masuk';
        return view($view, $data);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $masukModel     = new Barang_masukModel();
        $masterDataModel = new Master_dataModel();

        // kunci_stok format: id_stok|id_barang|id_warna|id_jenis_bahan
        $kunci_stok = $this->request->getPost('kunci_stok');
        $parts      = explode('|', $kunci_stok);

        if (count($parts) < 4) {
            return redirect()->back()->with('error', 'Data stok tidak valid');
        }

        [$id_stok, $id_barang, $id_warna, $id_jenis_bahan] = $parts;

        $jumlah = (int) $this->request->getPost('jumlah_masuk');
        $satuan = $this->request->getPost('satuan');

        if ($satuan === '__custom__') {
            $satuan = $this->request->getPost('custom_satuan');
        }

        if (!empty($id_barang) && !empty($satuan)) {
            $masterDataModel->update($id_barang, ['satuan' => $satuan]);
        }

        $data = [
            'id_barang'      => $id_barang,
            'id_warna'       => $id_warna       ?: null,
            'id_jenis_bahan' => $id_jenis_bahan ?: null,
            'id_supplier'    => $this->request->getPost('id_supplier') ?: null,
            'jumlah_masuk'   => $jumlah,
            'tgl_masuk'      => $this->request->getPost('tgl_masuk'),
            'id_user'        => session()->get('id_user')
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        // Insert to barang_masuk
        $masukModel->insert($data);

        // Update stok by id_stok (primary key)
        $db->table('stok_barang')
            ->where('id_stok', (int) $id_stok)
            ->set('jumlah_stok', 'jumlah_stok + ' . $jumlah, false)
            ->update();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menambahkan barang masuk');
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

            $detail_log = "Mencatat barang masuk: " . $nama_prod . ($kode_prod ? " (" . $kode_prod . ")" : "")
                . ($warnaName ? " - Warna: " . $warnaName : "")
                . ($bahanName ? " - Bahan: " . $bahanName : "")
                . " sebanyak " . $jumlah . " " . ($satuan ?: 'pcs');

            $historiModel = new \App\Models\HistoriModel();
            $historiModel->insert([
                'tipe_barang' => 'Masuk',
                'aksi'        => 'Tambah',
                'detail'      => $detail_log,
                'nama_user'   => session()->get('username') ?: 'System',
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            // Ignore log errors so main transaction isn't broken
        }

        return redirect()->to('/barang_masuk')->with('success', 'Barang masuk berhasil dicatat dan stok diperbarui');
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $masukModel     = new Barang_masukModel();
        $masterDataModel = new Master_dataModel();

        $old_masuk = $masukModel->find($id);
        if (!$old_masuk) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // kunci_stok format: id_stok|id_barang|id_warna|id_jenis_bahan
        $kunci_stok = $this->request->getPost('kunci_stok');
        $parts      = explode('|', $kunci_stok);

        if (count($parts) < 4) {
            return redirect()->back()->with('error', 'Data stok tidak valid');
        }

        [$new_id_stok, $new_id_barang, $new_id_warna, $new_id_jenis_bahan] = $parts;

        $jumlah = (int) $this->request->getPost('jumlah_masuk');
        $satuan = $this->request->getPost('satuan');

        if ($satuan === '__custom__') {
            $satuan = $this->request->getPost('custom_satuan');
        }

        if (!empty($new_id_barang) && !empty($satuan)) {
            $masterDataModel->update($new_id_barang, ['satuan' => $satuan]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Revert old stock adjustment
        $old_stok = $db->table('stok_barang')
            ->where('id_barang', $old_masuk['id_barang'])
            ->where('id_warna', $old_masuk['id_warna'] ?: null)
            ->where('id_jenis_bahan', $old_masuk['id_jenis_bahan'] ?: null)
            ->get()->getRowArray();

        if ($old_stok) {
            $db->table('stok_barang')
                ->where('id_stok', $old_stok['id_stok'])
                ->set('jumlah_stok', 'jumlah_stok - ' . $old_masuk['jumlah_masuk'], false)
                ->update();
        }

        // 2. Apply new stock adjustment
        $db->table('stok_barang')
            ->where('id_stok', (int) $new_id_stok)
            ->set('jumlah_stok', 'jumlah_stok + ' . $jumlah, false)
            ->update();

        // 3. Update barang_masuk record
        $data = [
            'id_barang'      => $new_id_barang,
            'id_warna'       => $new_id_warna       ?: null,
            'id_jenis_bahan' => $new_id_jenis_bahan ?: null,
            'id_supplier'    => $this->request->getPost('id_supplier') ?: null,
            'jumlah_masuk'   => $jumlah,
            'tgl_masuk'      => $this->request->getPost('tgl_masuk'),
            'id_user'        => session()->get('id_user')
        ];
        $masukModel->update($id, $data);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal memperbarui data barang masuk');
        }

        // Log the activity
        try {
            $old_prod = $masterDataModel->find($old_masuk['id_barang']);
            $old_nama = $old_prod ? $old_prod['nama_barang'] : $old_masuk['id_barang'];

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

            $detail_log = "Mengubah data barang masuk ID #{$id}: "
                . "Semula: " . $old_nama . " (" . $old_masuk['jumlah_masuk'] . " " . ($old_masuk['satuan'] ?: 'pcs') . ") "
                . "Menjadi: " . $new_nama . ($warnaName ? " - Warna: " . $warnaName : "") . ($bahanName ? " - Bahan: " . $bahanName : "") . " (" . $jumlah . " " . ($satuan ?: 'pcs') . ")";

            $historiModel = new \App\Models\HistoriModel();
            $historiModel->insert([
                'tipe_barang' => 'Masuk',
                'aksi'        => 'Edit',
                'detail'      => $detail_log,
                'nama_user'   => session()->get('username') ?: 'System',
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            // Ignore
        }

        return redirect()->to('/barang_masuk')->with('success', 'Data barang masuk berhasil diperbarui');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $masukModel = new Barang_masukModel();
        $old_masuk = $masukModel->find($id);

        if (!$old_masuk) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Find corresponding stok_barang record
        $stokRecord = $db->table('stok_barang')
            ->where('id_barang', $old_masuk['id_barang'])
            ->where('id_warna', $old_masuk['id_warna'] ?: null)
            ->where('id_jenis_bahan', $old_masuk['id_jenis_bahan'] ?: null)
            ->get()->getRowArray();

        if ($stokRecord) {
            // Decrement the stock
            $db->table('stok_barang')
                ->where('id_stok', $stokRecord['id_stok'])
                ->set('jumlah_stok', 'jumlah_stok - ' . $old_masuk['jumlah_masuk'], false)
                ->update();
        }

        // Delete barang_masuk entry
        $masukModel->delete($id);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menghapus data barang masuk');
        }

        // Log the activity
        try {
            $masterDataModel = new Master_dataModel();
            $prod = $masterDataModel->find($old_masuk['id_barang']);
            $nama_prod = $prod ? $prod['nama_barang'] : $old_masuk['id_barang'];

            $detail_log = "Menghapus data barang masuk: " . $nama_prod . " sebanyak " . $old_masuk['jumlah_masuk'] . " " . ($old_masuk['satuan'] ?: 'pcs');

            $historiModel = new \App\Models\HistoriModel();
            $historiModel->insert([
                'tipe_barang' => 'Masuk',
                'aksi'        => 'Hapus',
                'detail'      => $detail_log,
                'nama_user'   => session()->get('username') ?: 'System',
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        } catch (\Exception $e) {
            // Ignore
        }

        return redirect()->to('/barang_masuk')->with('success', 'Data barang masuk berhasil dihapus dan stok diperbarui');
    }

    public function exportPdf($supplier_id)
    {
        if (!in_array(session()->get('role'), ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $masukModel = new Barang_masukModel();
        $supplierModel = new \App\Models\SupplierModel();

        $query = $masukModel
            ->select('barang_masuk.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, master_data.satuan, supplier.nama_supplier, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
            ->join('master_data', 'master_data.id_barang = barang_masuk.id_barang', 'left')
            ->join('supplier',    'supplier.id_supplier = barang_masuk.id_supplier', 'left')
            ->join('warna',       'warna.id_warna = barang_masuk.id_warna', 'left')
            ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = barang_masuk.id_jenis_bahan', 'left')
            ->orderBy('tgl_masuk', 'DESC');

        if ($supplier_id !== 'all') {
            $query->where('barang_masuk.id_supplier', $supplier_id);
            $supplierName = $supplierModel->find($supplier_id)['nama_supplier'] ?? 'Unknown';
            $title = 'Laporan Barang Masuk - Supplier: ' . $supplierName;
        } else {
            $title = 'Laporan Barang Masuk - Semua Supplier';
        }

        $data = [
            'title'   => $title,
            'masuk'   => $query->findAll(),
            'tanggal' => date('d M Y, H:i')
        ];

        return view('role/owner/export_masuk_pdf', $data);
    }

    public function exportExcel($supplier_id)
    {
        if (!in_array(session()->get('role'), ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $masukModel = new Barang_masukModel();
        $supplierModel = new \App\Models\SupplierModel();

        $query = $masukModel
            ->select('barang_masuk.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, master_data.satuan, supplier.nama_supplier, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
            ->join('master_data', 'master_data.id_barang = barang_masuk.id_barang', 'left')
            ->join('supplier',    'supplier.id_supplier = barang_masuk.id_supplier', 'left')
            ->join('warna',       'warna.id_warna = barang_masuk.id_warna', 'left')
            ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = barang_masuk.id_jenis_bahan', 'left')
            ->orderBy('tgl_masuk', 'DESC');

        if ($supplier_id !== 'all') {
            $query->where('barang_masuk.id_supplier', $supplier_id);
            $supplierName = $supplierModel->find($supplier_id)['nama_supplier'] ?? 'Unknown';
            $filename = 'Barang_Masuk_' . str_replace(' ', '_', $supplierName) . '_' . date('d-m-Y') . '.csv';
        } else {
            $filename = 'Barang_Masuk_Semua_Supplier_' . date('d-m-Y') . '.csv';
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
        fputcsv($output, ['No', 'Tanggal Masuk', 'Kode Barang', 'Nama Barang', 'Warna', 'Bahan', 'Jumlah', 'Satuan', 'Supplier'], ';');

        $no = 1;
        foreach ($data as $row) {
            $bahan = ($row['nama_bahan'] ?? '') . (!empty($row['warna_bahan']) ? ' [' . $row['warna_bahan'] . ']' : '');
            fputcsv($output, [
                $no++,
                date('d/m/Y', strtotime($row['tgl_masuk'])),
                $row['kode_produk'] ?? '-',
                $row['nama_barang'] ?? '-',
                $row['nama_warna'] ?? '-',
                $bahan ?: '-',
                $row['jumlah_masuk'],
                $row['satuan'] ?? 'pcs',
                $row['nama_supplier'] ?? '-'
            ], ';');
        }

        fclose($output);
        exit;
    }
}
