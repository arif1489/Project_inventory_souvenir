<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class Supplier extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $supplierModel = new SupplierModel();
        
        $data = [
            'title' => 'Data Supplier',
            'supplier' => $supplierModel->findAll()
        ];
        return view('role/admin/supplier', $data);
    }

    public function store()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $supplierModel = new SupplierModel();
        $lokasiInput = trim($this->request->getPost('lokasi'));
        
        if (empty($lokasiInput)) {
            return redirect()->to('/supplier')->with('error', 'Lokasi tidak boleh kosong');
        }

        $id_supplier = $this->request->getPost('id_supplier');
        if (empty($id_supplier)) {
            $existing = $supplierModel->select('id_supplier')->findAll();
            $max_id = 0;
            foreach ($existing as $row) {
                $val = intval($row['id_supplier']);
                if ($val > $max_id) {
                    $max_id = $val;
                }
            }
            if ($max_id < 101) {
                $id_supplier = '101';
            } else {
                $id_supplier = strval($max_id + 101);
            }
        }

        $supplierModel->insert([
            'id_supplier'   => $id_supplier,
            'kode_supplier' => $this->request->getPost('kode_supplier'),
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'lokasi'        => strtoupper($lokasiInput)
        ]);
        return redirect()->to('/supplier')->with('success', 'Supplier ditambahkan');
    }

    public function update($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $supplierModel = new SupplierModel();
        $lokasiInput = trim($this->request->getPost('lokasi'));

        if (empty($lokasiInput)) {
            return redirect()->to('/supplier')->with('error', 'Lokasi tidak boleh kosong');
        }

        $supplierModel->update($id, [
            'kode_supplier' => $this->request->getPost('kode_supplier'),
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'lokasi'        => strtoupper($lokasiInput)
        ]);
        return redirect()->to('/supplier')->with('success', 'Supplier diupdate');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $supplierModel = new SupplierModel();
        $supplierModel->delete($id);
        return redirect()->to('/supplier')->with('success', 'Supplier dihapus');
    }
}
