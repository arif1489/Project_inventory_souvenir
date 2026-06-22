<?php

namespace App\Controllers;

use App\Models\Jenis_bahanModel;

class JenisBahan extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $jenisBahanModel = new Jenis_bahanModel();
        $data = [
            'title'       => 'Jenis Bahan',
            'jenis_bahan' => $jenisBahanModel->findAll()
        ];
        return view('role/admin/jenis_bahan', $data);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $jenisBahanModel = new Jenis_bahanModel();
        $data = [
            'id_jenis_bahan' => $this->request->getPost('id_jenis_bahan'),
            'nama_bahan'     => $this->request->getPost('nama_bahan'),
            'warna_bahan'    => $this->request->getPost('warna_bahan')
        ];

        $jenisBahanModel->insert($data);
        return redirect()->to('/masterdata')->with('success', 'Jenis Bahan berhasil ditambahkan')->with('active_tab', 'bahan');
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $jenisBahanModel = new Jenis_bahanModel();
        $data = [
            'nama_bahan'  => $this->request->getPost('nama_bahan'),
            'warna_bahan' => $this->request->getPost('warna_bahan')
        ];

        $jenisBahanModel->update($id, $data);
        return redirect()->to('/masterdata')->with('success', 'Jenis Bahan berhasil diupdate')->with('active_tab', 'bahan');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $jenisBahanModel = new Jenis_bahanModel();
        $jenisBahanModel->delete($id);
        return redirect()->to('/masterdata')->with('success', 'Jenis Bahan berhasil dihapus')->with('active_tab', 'bahan');
    }
}
