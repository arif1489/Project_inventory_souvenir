<?php

namespace App\Controllers;

use App\Models\Permintaan_barangModel;
use App\Models\Master_dataModel;

class Permintaan_barang extends BaseController
{
    public function index()
    {
        $permintaanModel = new Permintaan_barangModel();
        $masterModel = new Master_dataModel();

        $role = session()->get('role');
        $id_user = session()->get('id_user');
        $isOwnerReport = ($role == 'owner');

        // Query data permintaan
        if ($role == 'karyawan') {
            $dataPermintaan = $permintaanModel->select('permintaan_barang.*, master_data.nama_barang, user_souvenir.nama_user')
                ->join('master_data', 'master_data.id_barang = permintaan_barang.id_barang', 'left')
                ->join('user_souvenir', 'user_souvenir.id_user = permintaan_barang.id_user', 'left')
                ->where('permintaan_barang.id_user', $id_user)
                ->orderBy('tanggal_request', 'DESC')
                ->findAll();
        } else {
            $dataPermintaan = $permintaanModel->select('permintaan_barang.*, master_data.nama_barang, user_souvenir.nama_user')
                ->join('master_data', 'master_data.id_barang = permintaan_barang.id_barang', 'left')
                ->join('user_souvenir', 'user_souvenir.id_user = permintaan_barang.id_user', 'left')
                ->orderBy('tanggal_request', 'DESC')
                ->findAll();
        }

        $data = [
            'title'       => $isOwnerReport ? 'Laporan Permintaan Barang' : 'Permintaan Barang',
            'is_report'   => $isOwnerReport,
            'permintaan'  => $dataPermintaan,
            'master_data' => $masterModel->findAll(),
            'satuan_list' => ['pcs', 'roll', 'meter', 'box', 'lembar'],
        ];
        
        $view = match($role) {
            'admin'    => 'role/admin/permintaan_barang',
            'owner'    => 'role/owner/permintaan_barang',
            default    => 'role/karyawan/permintaan_barang',
        };
        return view($view, $data);
    }

    public function store()
    {
        $permintaanModel = new Permintaan_barangModel();
        
        // Menangkap input satuan dari dropdown atau input manual
        $satuan = $this->request->getPost('satuan');
        if ($satuan === 'tambah_baru') {
            $satuan = $this->request->getPost('satuan_baru');
        }
        
        $data = [
            'id_user'           => session()->get('id_user'),
            'id_barang'         => $this->request->getPost('id_barang'),
            'jumlah_permintaan' => $this->request->getPost('jumlah_permintaan'),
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
        if (session()->get('role') == 'karyawan') {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $permintaanModel = new Permintaan_barangModel();
        $status = $this->request->getPost('status');
        
        $permintaanModel->update($id, ['status' => $status]);
        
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

        if ($role == 'karyawan') {
            if ($perm['id_user'] != session()->get('id_user') || $perm['status'] != 'Menunggu') {
                return redirect()->back()->with('error', 'Akses ditolak atau permintaan sudah diproses');
            }
            $data = [
                'id_barang'         => $this->request->getPost('id_barang'),
                'jumlah_permintaan' => $this->request->getPost('jumlah_permintaan'),
                'satuan'            => $this->request->getPost('satuan'),
                'tanggal_request'   => $this->request->getPost('tanggal_request'),
                'keterangan'        => $this->request->getPost('keterangan'),
                'status'            => 'Menunggu'
            ];
        } else {
            $data = [
                'id_barang'         => $this->request->getPost('id_barang'),
                'jumlah_permintaan' => $this->request->getPost('jumlah_permintaan'),
                'satuan'            => $this->request->getPost('satuan'),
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

        if (session()->get('role') == 'karyawan') {
            if ($perm['id_user'] != session()->get('id_user') || $perm['status'] != 'Menunggu') {
                return redirect()->back()->with('error', 'Tidak bisa menghapus permintaan yang sudah diproses atau bukan milik Anda');
            }
        }

        $permintaanModel->delete($id);
        return redirect()->to('/permintaan')->with('success', 'Data permintaan dihapus');
    }
}