<?php

namespace App\Controllers;

use App\Models\WarnaModel;

class Warna extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $warnaModel = new WarnaModel();
        $data = [
            'title' => 'Data Warna',
            'warna' => $warnaModel->findAll()
        ];
        return view('role/admin/warna', $data);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $warnaModel = new WarnaModel();
        $data = [
            'id_warna'   => $this->request->getPost('id_warna'),
            'nama_warna' => $this->request->getPost('nama_warna')
        ];

        $warnaModel->insert($data);
        return redirect()->to('/masterdata')->with('success', 'Warna berhasil ditambahkan')->with('active_tab', 'warna');
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $warnaModel = new WarnaModel();
        $data = [
            'nama_warna' => $this->request->getPost('nama_warna')
        ];

        $warnaModel->update($id, $data);
        return redirect()->to('/masterdata')->with('success', 'Warna berhasil diupdate')->with('active_tab', 'warna');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
        }

        $warnaModel = new WarnaModel();
        $warnaModel->delete($id);
        return redirect()->to('/masterdata')->with('success', 'Warna berhasil dihapus')->with('active_tab', 'warna');
    }
}
