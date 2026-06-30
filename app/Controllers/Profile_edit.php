<?php

namespace App\Controllers;

use App\Models\User_souvenirModel;

class Profile_edit extends BaseController
{
    public function index()
    {
        $id_user = session()->get('id_user');
        $userModel = new User_souvenirModel();
        $user = $userModel->find($id_user);

        $data = [
            'title' => 'Edit Profile',
            'user' => $user
        ];
        $role = session()->get('role');
        $view = match($role) {
            'owner'    => 'role/owner/edit_profile',
            'admin'    => 'role/admin/edit_profile',
            'produksi' => 'role/produksi/edit_profile',
            default    => 'role/produksi/edit_profile',
        };
        return view($view, $data);
    }

    public function update()
    {
        $id_user = session()->get('id_user');
        $userModel = new User_souvenirModel();
        $user = $userModel->find($id_user);

        $username = $this->request->getPost('username');
        if (empty($username)) {
            return redirect()->back()->with('error', 'Username tidak boleh kosong');
        }

        $dataUpdate = [
            'nama_user' => $username
        ];

        // Handle profile picture upload
        $file = $this->request->getFile('foto_profil');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Validate file type & size
            $validationRules = [
                'foto_profil' => [
                    'rules' => 'uploaded[foto_profil]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png]|max_size[foto_profil,2048]',
                    'errors' => [
                        'is_image' => 'File harus berupa gambar.',
                        'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG.',
                        'max_size' => 'Ukuran gambar maksimal adalah 2MB.'
                    ]
                ]
            ];

            if (!$this->validate($validationRules)) {
                return redirect()->back()->with('error', $this->validator->getError('foto_profil'));
            }

            // Generate new name and move file to public/uploads/profile/
            $newName = $file->getRandomName();
            
            // Ensure directory exists
            $uploadPath = ROOTPATH . 'public/uploads/profile/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $file->move($uploadPath, $newName);

            // Delete old file if exists
            if (!empty($user['foto_profil']) && file_exists($uploadPath . $user['foto_profil'])) {
                @unlink($uploadPath . $user['foto_profil']);
            }

            $dataUpdate['foto_profil'] = $newName;
            session()->set('foto_profil', $newName);
        }

        $userModel->update($id_user, $dataUpdate);

        // Update session username
        session()->set('username', $username);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui');
    }
}
