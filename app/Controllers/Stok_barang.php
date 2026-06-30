<?php

namespace App\Controllers;

use App\Models\Stok_barangModel;
use App\Models\Kategori_barangModel;
use App\Models\Master_dataModel;
use App\Models\WarnaModel;
use App\Models\SupplierModel;
use App\Models\Jenis_bahanModel;

class Stok_barang extends BaseController
{
    public function index()
    {
        if (session()->get('role') == 'produksi') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $stokModel       = new Stok_barangModel();
        $kategoriModel   = new Kategori_barangModel();
        $masterModel     = new Master_dataModel();
        $warnaModel      = new WarnaModel();
        $supplierModel   = new SupplierModel();
        $jenisBahanModel = new Jenis_bahanModel();

        $db = \Config\Database::connect();
        $rekap_supplier = $db->table('barang_masuk')
            ->select('supplier.nama_supplier, 
                      master_data.kode_barang AS kode_produk, 
                      master_data.nama_barang, 
                      warna.nama_warna, 
                      jenis_bahan.nama_bahan, 
                      jenis_bahan.warna_bahan, 
                      master_data.satuan,
                      SUM(barang_masuk.jumlah_masuk) as total_masuk, 
                      stok_barang.jumlah_stok')
            ->join('supplier', 'supplier.id_supplier = barang_masuk.id_supplier')
            ->join('master_data', 'master_data.id_barang = barang_masuk.id_barang')
            ->join('stok_barang', 'stok_barang.id_barang = barang_masuk.id_barang 
                                   AND (stok_barang.id_warna = barang_masuk.id_warna OR (stok_barang.id_warna IS NULL AND barang_masuk.id_warna IS NULL)) 
                                   AND (stok_barang.id_jenis_bahan = barang_masuk.id_jenis_bahan OR (stok_barang.id_jenis_bahan IS NULL AND barang_masuk.id_jenis_bahan IS NULL))', 'left')
            ->join('warna', 'warna.id_warna = barang_masuk.id_warna', 'left')
            ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = barang_masuk.id_jenis_bahan', 'left')
            ->groupBy('barang_masuk.id_supplier, barang_masuk.id_barang, barang_masuk.id_warna, barang_masuk.id_jenis_bahan')
            ->get()->getResultArray();

        $isOwnerReport = session()->get('role') == 'owner';
        $data = [
            'title'       => $isOwnerReport ? 'Laporan Stok Barang' : 'Stok Barang',
            'is_report'   => $isOwnerReport,
            // stok_barang schema: id_stok, id_barang, jumlah_stok, id_warna, id_jenis_bahan, last_updated
            // No id_kategori or id_supplier columns in stok_barang
            'barang'      => $stokModel
                ->select('stok_barang.*, 
                          master_data.kode_barang AS kode_produk, 
                          master_data.nama_barang, 
                          master_data.id_kategori,
                          kategori_barang.nama_kategori, 
                          warna.nama_warna, 
                          jenis_bahan.nama_bahan, 
                          jenis_bahan.warna_bahan,
                          master_data.satuan')
                ->join('master_data',     'master_data.id_barang = stok_barang.id_barang',           'left')
                ->join('kategori_barang', 'kategori_barang.id_kategori = master_data.id_kategori',   'left')
                ->join('warna',           'warna.id_warna = stok_barang.id_warna',                   'left')
                ->join('jenis_bahan',     'jenis_bahan.id_jenis_bahan = stok_barang.id_jenis_bahan', 'left')
                ->orderBy('stok_barang.last_updated', 'DESC')
                ->orderBy('master_data.nama_barang', 'ASC')
                ->findAll(),
            'kategori'    => $kategoriModel->findAll(),
            'master_data' => $masterModel->findAll(),
            'warna'       => $warnaModel->findAll(),
            'supplier'    => $supplierModel->findAll(),
            'jenis_bahan' => $jenisBahanModel->findAll(),
            'satuan_list' => array_values(array_unique(array_filter(array_column($masterModel->findAll(), 'satuan')))),
            'rekap_supplier' => $rekap_supplier
        ];
        $view = ($isOwnerReport) ? 'role/owner/laporan_stok' : 'role/admin/stok_barang';
        return view($view, $data);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $stokModel = new Stok_barangModel();
        $masterDataModel = new Master_dataModel();

        // Unique key in stok_barang: (id_barang, id_warna, id_jenis_bahan)
        $id_barang      = $this->request->getPost('id_barang');
        $id_warna       = $this->request->getPost('id_warna')       ?: null;
        $id_jenis_bahan = $this->request->getPost('id_jenis_bahan') ?: null;
        $satuan         = $this->request->getPost('satuan');

        if ($satuan === '__custom__') {
            $satuan = $this->request->getPost('custom_satuan');
        }

        if (!empty($satuan) && !empty($id_barang)) {
            $masterDataModel->update($id_barang, ['satuan' => $satuan]);
        }

        // Check for duplicate entry
        $stokModel->where('id_barang', $id_barang);

        if ($id_warna) {
            $stokModel->where('id_warna', $id_warna);
        } else {
            $stokModel->where('id_warna IS NULL', null, false);
        }

        if ($id_jenis_bahan) {
            $stokModel->where('id_jenis_bahan', $id_jenis_bahan);
        } else {
            $stokModel->where('id_jenis_bahan IS NULL', null, false);
        }

        $existing = $stokModel->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Entri stok dengan kombinasi barang, warna, dan bahan tersebut sudah ada.');
        }

        $data = [
            'id_barang'      => $id_barang,
            'id_warna'       => $id_warna,
            'id_jenis_bahan' => $id_jenis_bahan,
            'jumlah_stok'    => $this->request->getPost('jumlah_stok') ?? 0,
        ];

        $stokModel->insert($data);
        return redirect()->to('/barang')->with('success', 'Data stok barang berhasil ditambahkan');
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $stokModel = new Stok_barangModel();
        $masterDataModel = new Master_dataModel();

        $id_barang      = $this->request->getPost('id_barang');
        $id_warna       = $this->request->getPost('id_warna') ?: null;
        $id_jenis_bahan = $this->request->getPost('id_jenis_bahan') ?: null;
        $satuan         = $this->request->getPost('satuan');

        if ($satuan === '__custom__') {
            $satuan = $this->request->getPost('custom_satuan');
        }

        if (!empty($satuan) && !empty($id_barang)) {
            $masterDataModel->update($id_barang, ['satuan' => $satuan]);
        }

        // Prevent duplicate stok entry for the same combination
        $existing = $stokModel
            ->where('id_barang', $id_barang)
            ->where('id_warna', $id_warna)
            ->where('id_jenis_bahan', $id_jenis_bahan)
            ->where('id_stok !=', $id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Entri stok dengan kombinasi barang, warna, dan bahan tersebut sudah ada.')->withInput();
        }

        $data = [
            'id_barang'      => $id_barang,
            'id_warna'       => $id_warna,
            'id_jenis_bahan' => $id_jenis_bahan,
            'jumlah_stok'    => $this->request->getPost('jumlah_stok'),
        ];

        $stokModel->update($id, $data);

        return redirect()->to('/barang')->with('success', 'Data stok barang berhasil diupdate');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $stokModel = new Stok_barangModel();
        $stokModel->delete($id);

        return redirect()->to('/barang')->with('success', 'Data stok barang berhasil dihapus');
    }

    public function exportExcel()
    {
        if (!in_array(session()->get('role'), ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $filter = $this->request->getGet('filter');

        $stokModel = new Stok_barangModel();
        $query = $stokModel
            ->select('master_data.kode_barang AS kode_produk,
                      master_data.nama_barang,
                      kategori_barang.nama_kategori,
                      warna.nama_warna,
                      jenis_bahan.nama_bahan,
                      jenis_bahan.warna_bahan,
                      stok_barang.jumlah_stok,
                      master_data.satuan,
                      stok_barang.last_updated')
            ->join('master_data',     'master_data.id_barang = stok_barang.id_barang',           'left')
            ->join('kategori_barang', 'kategori_barang.id_kategori = master_data.id_kategori',   'left')
            ->join('warna',           'warna.id_warna = stok_barang.id_warna',                   'left')
            ->join('jenis_bahan',     'jenis_bahan.id_jenis_bahan = stok_barang.id_jenis_bahan', 'left')
            ->orderBy('master_data.nama_barang', 'ASC');

        if ($filter === 'menipis') {
            $query->where('stok_barang.jumlah_stok <=', 10);
        } elseif ($filter === 'aman') {
            $query->where('stok_barang.jumlah_stok >', 10);
        }

        $data = $query->findAll();

        $titleSuffix = '';
        if ($filter === 'menipis') {
            $titleSuffix = '_Menipis';
        } elseif ($filter === 'aman') {
            $titleSuffix = '_Aman';
        }
        $filename = 'Stok_Barang' . $titleSuffix . '_' . date('d-m-Y') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        // BOM untuk Excel agar bisa baca UTF-8
        fputs($output, "\xEF\xBB\xBF");

        // Header row
        fputcsv($output, ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Warna', 'Bahan', 'Warna Bahan', 'Stok', 'Satuan', 'Terakhir Update'], ';');

        $no = 1;
        foreach ($data as $row) {
            fputcsv($output, [
                $no++,
                $row['kode_produk']    ?? '-',
                $row['nama_barang']    ?? '-',
                $row['nama_kategori']  ?? '-',
                $row['nama_warna']     ?? '-',
                $row['nama_bahan']     ?? '-',
                $row['warna_bahan']    ?? '-',
                $row['jumlah_stok']    ?? 0,
                $row['satuan']         ?? '-',
                !empty($row['last_updated']) ? date('d/m/Y H:i', strtotime($row['last_updated'])) : '-',
            ], ';');
        }

        fclose($output);
        exit;
    }

    public function exportPdf()
    {
        if (!in_array(session()->get('role'), ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $filter = $this->request->getGet('filter');

        $stokModel = new Stok_barangModel();
        $query = $stokModel
            ->select('master_data.kode_barang AS kode_produk,
                      master_data.nama_barang,
                      kategori_barang.nama_kategori,
                      warna.nama_warna,
                      jenis_bahan.nama_bahan,
                      jenis_bahan.warna_bahan,
                      stok_barang.jumlah_stok,
                      master_data.satuan,
                      stok_barang.last_updated')
            ->join('master_data',     'master_data.id_barang = stok_barang.id_barang',           'left')
            ->join('kategori_barang', 'kategori_barang.id_kategori = master_data.id_kategori',   'left')
            ->join('warna',           'warna.id_warna = stok_barang.id_warna',                   'left')
            ->join('jenis_bahan',     'jenis_bahan.id_jenis_bahan = stok_barang.id_jenis_bahan', 'left')
            ->orderBy('master_data.nama_barang', 'ASC');

        if ($filter === 'menipis') {
            $query->where('stok_barang.jumlah_stok <=', 10);
        } elseif ($filter === 'aman') {
            $query->where('stok_barang.jumlah_stok >', 10);
        }

        $barang = $query->findAll();

        $title = 'Laporan Data Stok Barang';
        if ($filter === 'menipis') {
            $title = 'Laporan Data Stok Barang Menipis';
        } elseif ($filter === 'aman') {
            $title = 'Laporan Data Stok Barang Aman';
        }

        $role = session()->get('role');
        $view = ($role == 'owner') ? 'role/owner/export_stok_pdf' : 'role/admin/export_stok_pdf';
        return view($view, [
            'barang'     => $barang,
            'tanggal'    => date('d F Y'),
            'title'      => $title,
        ]);
    }
}
