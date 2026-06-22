<?php

namespace App\Controllers;

use App\Models\Kategori_barangModel;

class Kategori extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $kategoriModel = new Kategori_barangModel();
        
        $data = [
            'title' => 'Kategori Barang',
            'kategori' => $kategoriModel->findAll()
        ];
        return view('role/admin/kategori_barang', $data);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $kategoriModel = new Kategori_barangModel();
        $kategoriModel->insert([
            'id_kategori'   => $this->request->getPost('id_kategori'),
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ]);
        return redirect()->to('/masterdata')->with('success', 'Kategori ditambahkan')->with('active_tab', 'kategori');
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $kategoriModel = new Kategori_barangModel();
        $kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
        ]);
        return redirect()->to('/masterdata')->with('success', 'Kategori diupdate')->with('active_tab', 'kategori');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $kategoriModel = new Kategori_barangModel();
        $kategoriModel->delete($id);
        return redirect()->to('/masterdata')->with('success', 'Kategori dihapus')->with('active_tab', 'kategori');
    }
}
