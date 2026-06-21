<?php

namespace App\Controllers;

use App\Models\User_souvenirModel;

class Login extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('login');
    }

    public function process()
    {
        $users = new User_souvenirModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if(empty($username) || empty($password)){
            return redirect()->back()->with('error', 'Username & Password are required');
        }

        $user = $users->where('nama_user', $username)->orWhere('role', $username)->first();

        if ($user) {
            if ($user['password'] === $password || md5($password) === $user['password'] || password_verify($password, $user['password'])) {
                session()->set([
                    'id_user'     => $user['id_user'],
                    'username'    => $user['nama_user'],
                    'role'        => $user['role'],
                    'foto_profil' => $user['foto_profil'] ?? null,
                    'isLoggedIn'  => true
                ]);
                return redirect()->to(base_url('dashboard'));
            } else {
                return redirect()->back()->with('error', 'Incorrect Password');
            }
        } else {
            return redirect()->back()->with('error', 'Username not found');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }
}
