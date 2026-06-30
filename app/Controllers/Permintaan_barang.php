<?php

namespace App\Controllers;

use App\Models\Permintaan_barangModel;
use App\Models\Master_dataModel;
use App\Models\WarnaModel;

class Permintaan_barang extends BaseController
{
    public function index()
    {
        $permintaanModel = new Permintaan_barangModel();
        $masterModel = new Master_dataModel();

        $role = session()->get('role');
        $id_user = session()->get('id_user');
        $isOwnerReport = ($role == 'owner');

        // Query data permintaan, joining jenis_bahan table
        if ($role == 'produksi') {
            $dataPermintaan = $permintaanModel->select('permintaan_barang.*, master_data.nama_barang, user_souvenir.nama_user, user_souvenir.role as user_role, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
                ->join('master_data', 'master_data.id_barang = permintaan_barang.id_barang', 'left')
                ->join('user_souvenir', 'user_souvenir.id_user = permintaan_barang.id_user', 'left')
                ->join('warna', 'warna.id_warna = permintaan_barang.id_warna', 'left')
                ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = permintaan_barang.id_jenis_bahan', 'left')
                ->where('permintaan_barang.id_user', $id_user)
                ->orderBy('tanggal_request', 'DESC')
                ->findAll();
        } else {
            $dataPermintaan = $permintaanModel->select('permintaan_barang.*, master_data.nama_barang, user_souvenir.nama_user, user_souvenir.role as user_role, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
                ->join('master_data', 'master_data.id_barang = permintaan_barang.id_barang', 'left')
                ->join('user_souvenir', 'user_souvenir.id_user = permintaan_barang.id_user', 'left')
                ->join('warna', 'warna.id_warna = permintaan_barang.id_warna', 'left')
                ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = permintaan_barang.id_jenis_bahan', 'left')
                ->orderBy('tanggal_request', 'DESC')
                ->findAll();
        }

        // Calculate totals for all requests in the database
        $allPermintaan = $permintaanModel->select('permintaan_barang.jumlah_permintaan, user_souvenir.role')
            ->join('user_souvenir', 'user_souvenir.id_user = permintaan_barang.id_user', 'left')
            ->findAll();

        $totalOwner = 0;
        $totalAdmin = 0;
        $totalKaryawan = 0;

        foreach ($allPermintaan as $p) {
            $j = (int)$p['jumlah_permintaan'];
            $uRole = $p['role'] ?? '';
            if ($uRole === 'owner') {
                $totalOwner += $j;
            } elseif ($uRole === 'admin') {
                $totalAdmin += $j;
            } else {
                $totalKaryawan += $j;
            }
        }

        $warnaModel = new WarnaModel();
        $stokModel = new \App\Models\Stok_barangModel();

        // Get available stock items for selection (showing current stock count)
        $barang = $stokModel
            ->select('stok_barang.*, master_data.nama_barang, master_data.kode_barang AS kode_produk, warna.nama_warna, jenis_bahan.nama_bahan, jenis_bahan.warna_bahan')
            ->join('master_data', 'master_data.id_barang = stok_barang.id_barang',           'left')
            ->join('warna',       'warna.id_warna = stok_barang.id_warna',                   'left')
            ->join('jenis_bahan', 'jenis_bahan.id_jenis_bahan = stok_barang.id_jenis_bahan', 'left')
            ->findAll();

        $data = [
            'title'          => $isOwnerReport ? 'Laporan Permintaan Barang' : 'Permintaan Barang',
            'is_report'      => $isOwnerReport,
            'permintaan'     => $dataPermintaan,
            'master_data'    => $masterModel->findAll(),
            'warna'          => $warnaModel->findAll(),
            'barang'         => $barang,
            'satuan_list'    => ['pcs', 'roll', 'meter', 'box', 'lembar'],
            'total_owner'    => $totalOwner,
            'total_admin'    => $totalAdmin,
            'total_karyawan' => $totalKaryawan,
            'total_gabungan' => $totalOwner + $totalAdmin + $totalKaryawan,
        ];
        
        $view = match($role) {
            'admin'    => 'role/admin/permintaan_barang',
            'owner'    => 'role/owner/permintaan_barang',
            'produksi' => 'role/produksi/permintaan_barang',
            default    => 'role/produksi/permintaan_barang',
        };
        return view($view, $data);
    }

    public function store()
    {
        $permintaanModel = new Permintaan_barangModel();
        
        $kunci_stok = $this->request->getPost('kunci_stok');
        if (empty($kunci_stok)) {
            return redirect()->back()->with('error', 'Silakan pilih entri stok.');
        }

        $parts = explode('|', $kunci_stok);
        if (count($parts) < 4) {
            return redirect()->back()->with('error', 'Format entri stok tidak valid.');
        }

        [$id_stok, $id_barang, $id_warna, $id_jenis_bahan] = $parts;

        $stokModel = new \App\Models\Stok_barangModel();
        $stok_item = $stokModel->find($id_stok);
        if (!$stok_item) {
            return redirect()->back()->with('error', 'Data stok barang tidak ditemukan.');
        }

        $jumlah_permintaan = (int)$this->request->getPost('jumlah_permintaan');
        if ($jumlah_permintaan > (int)$stok_item['jumlah_stok']) {
            return redirect()->back()->with('error', 'Jumlah permintaan melebihi stok yang tersedia (' . $stok_item['jumlah_stok'] . ').');
        }

        $satuan = $stok_item['satuan'] ?: 'pcs';
        
        $data = [
            'id_user'           => session()->get('id_user'),
            'id_barang'         => $id_barang,
            'id_warna'          => $id_warna ?: null,
            'id_jenis_bahan'    => $id_jenis_bahan ?: null,
            'jumlah_permintaan' => $jumlah_permintaan,
            'satuan'            => $satuan,
            'tanggal_request'   => $this->request->getPost('tanggal_request'),
            'keterangan'        => $this->request->getPost('keterangan'),
            'status'            => 'Menunggu'
        ];
        
        $permintaanModel->insert($data);
        return redirect()->to('/permintaan')->with('success', 'Permintaan barang berhasil diajukan');
    }

    public function update_status($id)
    {
        if (session()->get('role') == 'produksi') {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $permintaanModel = new Permintaan_barangModel();
        $status = $this->request->getPost('status');
        $keterangan = $this->request->getPost('keterangan');
        
        $data = ['status' => $status];
        if ($status === 'Ditolak' && !empty($keterangan)) {
            $data['keterangan'] = $keterangan;
        }

        $permintaanModel->update($id, $data);
        
        return redirect()->to('/permintaan')->with('success', 'Status permintaan berhasil diupdate menjadi ' . $status);
    }

    public function update($id)
    {
        $permintaanModel = new Permintaan_barangModel();
        $perm = $permintaanModel->find($id);

        if (!$perm) {
            return redirect()->back()->with('error', 'Permintaan tidak ditemukan');
        }

        $role = session()->get('role');

        $kunci_stok = $this->request->getPost('kunci_stok');
        if (empty($kunci_stok)) {
            return redirect()->back()->with('error', 'Silakan pilih entri stok.');
        }

        $parts = explode('|', $kunci_stok);
        if (count($parts) < 4) {
            return redirect()->back()->with('error', 'Format entri stok tidak valid.');
        }

        [$id_stok, $id_barang, $id_warna, $id_jenis_bahan] = $parts;

        $stokModel = new \App\Models\Stok_barangModel();
        $stok_item = $stokModel->find($id_stok);
        if (!$stok_item) {
            return redirect()->back()->with('error', 'Data stok barang tidak ditemukan.');
        }

        $jumlah_permintaan = (int)$this->request->getPost('jumlah_permintaan');
        if ($jumlah_permintaan > (int)$stok_item['jumlah_stok']) {
            return redirect()->back()->with('error', 'Jumlah permintaan melebihi stok yang tersedia (' . $stok_item['jumlah_stok'] . ').');
        }

        $satuan = $stok_item['satuan'] ?: 'pcs';

        if ($role == 'produksi') {
            if ($perm['id_user'] != session()->get('id_user') || $perm['status'] != 'Menunggu') {
                return redirect()->back()->with('error', 'Akses ditolak atau permintaan sudah diproses');
            }
            $data = [
                'id_barang'         => $id_barang,
                'id_warna'          => $id_warna ?: null,
                'id_jenis_bahan'    => $id_jenis_bahan ?: null,
                'jumlah_permintaan' => $jumlah_permintaan,
                'satuan'            => $satuan,
                'tanggal_request'   => $this->request->getPost('tanggal_request'),
                'keterangan'        => $this->request->getPost('keterangan'),
                'status'            => 'Menunggu'
            ];
        } else {
            $data = [
                'id_barang'         => $id_barang,
                'id_warna'          => $id_warna ?: null,
                'id_jenis_bahan'    => $id_jenis_bahan ?: null,
                'jumlah_permintaan' => $jumlah_permintaan,
                'satuan'            => $satuan,
                'tanggal_request'   => $this->request->getPost('tanggal_request'),
                'keterangan'        => $this->request->getPost('keterangan'),
                'status'            => $this->request->getPost('status')
            ];
        }

        $permintaanModel->update($id, $data);
        return redirect()->to('/permintaan')->with('success', 'Permintaan barang berhasil diperbarui');
    }

    public function delete($id)
    {
        $permintaanModel = new Permintaan_barangModel();
        $perm = $permintaanModel->find($id);

        if (session()->get('role') == 'produksi') {
            if ($perm['id_user'] != session()->get('id_user') || $perm['status'] != 'Menunggu') {
                return redirect()->back()->with('error', 'Tidak bisa menghapus permintaan yang sudah diproses atau bukan milik Anda');
            }
        }

        $permintaanModel->delete($id);
        return redirect()->to('/permintaan')->with('success', 'Data permintaan dihapus');
    }
}