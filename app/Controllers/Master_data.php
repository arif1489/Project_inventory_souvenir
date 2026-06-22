<?php

namespace App\Controllers;

use App\Models\Master_dataModel;
use App\Models\Kategori_barangModel;
use App\Models\WarnaModel;
use App\Models\Jenis_bahanModel;

class Master_data extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $masterDataModel = new Master_dataModel();
        $kategoriModel   = new Kategori_barangModel();
        $warnaModel      = new WarnaModel();
        $jenisBahanModel = new Jenis_bahanModel();

        // Join master_data with kategori_barang to show nama_kategori
        $masterData = $masterDataModel
            ->select('master_data.*, kategori_barang.nama_kategori')
            ->join('kategori_barang', 'kategori_barang.id_kategori = master_data.id_kategori', 'left')
            ->orderBy('master_data.nama_barang', 'ASC')
            ->orderBy('master_data.id_barang', 'DESC')
            ->findAll();

        $data = [
            'title'       => 'Master Data Produk',
            'master_data' => $masterData,
            'kategori'    => $kategoriModel->findAll(),
            'warna'       => $warnaModel->findAll(),
            'jenis_bahan' => $jenisBahanModel->findAll(),
            'active_tab'  => session()->getFlashdata('active_tab') ?? 'produk'
        ];
        return view('role/admin/master_data', $data);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $masterDataModel = new Master_dataModel();

        // Auto-generate id_barang like BRG-XXX
        $existing = $masterDataModel->select('id_barang')->findAll();
        $maxNum = 0;
        foreach ($existing as $row) {
            if (preg_match('/BRG-(\d+)/i', $row['id_barang'], $matches)) {
                $num = intval($matches[1]);
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }
        $id_barang = 'BRG-' . str_pad($maxNum + 1, 3, '0', STR_PAD_LEFT);

        $data = [
            'id_barang'   => $id_barang,
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'id_kategori' => $this->request->getPost('id_kategori') ?: null,
            'satuan'      => $this->request->getPost('satuan') ?: 'pcs',
        ];

        $masterDataModel->insert($data);
        return redirect()->to('/masterdata')->with('success', 'Data berhasil ditambahkan')->with('active_tab', 'produk');
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $masterDataModel = new Master_dataModel();
        $data = [
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'id_kategori' => $this->request->getPost('id_kategori') ?: null,
            'satuan'      => $this->request->getPost('satuan') ?: 'pcs',
        ];

        $masterDataModel->update($id, $data);
        return redirect()->to('/masterdata')->with('success', 'Data berhasil diupdate')->with('active_tab', 'produk');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $masterDataModel = new Master_dataModel();
        $masterDataModel->delete($id);
        return redirect()->to('/masterdata')->with('success', 'Data berhasil dihapus')->with('active_tab', 'produk');
    }
}
