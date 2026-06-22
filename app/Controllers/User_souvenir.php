<?php

namespace App\Controllers;

use App\Models\User_souvenirModel;

class User_souvenir extends BaseController
{
    public function index()
    {
        // Only owner can access users
        if (session()->get('role') != 'owner') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $userModel = new User_souvenirModel();
        $data = [
            'title' => 'Manajemen User',
            'users' => $userModel->findAll()
        ];
        return view('role/owner/user_souvenir', $data);
    }

    public function store()
    {
        if (session()->get('role') != 'owner') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $userModel = new User_souvenirModel();
        
        // Cek nama_user
        $existing = $userModel->where('nama_user', $this->request->getPost('nama_user'))->first();
        if ($existing) return redirect()->back()->with('error', 'Username sudah digunakan');

        $role = $this->request->getPost('role');
        if ($role == 'owner') {
            return redirect()->back()->with('error', 'Tidak dapat membuat user dengan role Owner');
        }

        $userModel->insert([
            'id_user'   => $this->request->getPost('id_user'),
            'nama_user' => $this->request->getPost('nama_user'),
            'password'  => $this->request->getPost('password'), // plain like seed or md5, we match plain in auth currently too
            'role'      => $role
        ]);
        return redirect()->to('/user')->with('success', 'User berhasil ditambahkan');
    }

    public function update($id)
    {
        if (session()->get('role') != 'owner') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        $userModel = new User_souvenirModel();
        $currentUser = $userModel->find($id);
        if (!$currentUser) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan');
        }

        $role = $this->request->getPost('role');
        if ($currentUser['role'] == 'owner') {
            $role = 'owner';
        } else if ($role == 'owner') {
            return redirect()->back()->with('error', 'Tidak dapat mengubah role menjadi Owner');
        }

        $data = [
            'nama_user' => $this->request->getPost('nama_user'),
            'role'      => $role
        ];
        
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password; // or md5($password) depending on preference, db_cvsouvenir dumped password without hash
        }

        $userModel->update($id, $data);
        return redirect()->to('/user')->with('success', 'User berhasil diupdate');
    }

    public function delete($id)
    {
        if (session()->get('role') != 'owner') return redirect()->to('/dashboard')->with('error', 'Akses ditolak');

        if ($id == session()->get('id_user')) {
             return redirect()->back()->with('error', 'Tidak bisa menghapus akun yang sedang digunakan');
        }

        $userModel = new User_souvenirModel();
        $userModel->delete($id);
        return redirect()->to('/user')->with('success', 'User dihapus');
    }
}
