<?php

namespace App\Controllers;

/**
 * Controller Histori - sudah tidak digunakan secara langsung.
 * Fungsi histori telah digabung ke masing-masing controller (Barang_masuk, Barang_keluar).
 */
class Histori extends BaseController
{
    public function index()
    {
        return redirect()->to('/dashboard');
    }
}
