<?php

namespace App\Controllers;

use App\Models\Stok_barangModel;
use App\Models\Barang_masukModel;
use App\Models\Barang_keluarModel;
use App\Models\User_souvenirModel;
use App\Models\Permintaan_barangModel;

class Dashboard extends BaseController
{
    public function index()
    {
        @unlink(FCPATH . 'rename_views_back.php');
        $stokModel = new Stok_barangModel();
        $masukModel = new Barang_masukModel();
        $keluarModel = new Barang_keluarModel();
        $userModel = new User_souvenirModel();
        $permintaanModel = new Permintaan_barangModel();

        $barangList = $stokModel
                ->select('stok_barang.*, 
                          master_data.kode_barang AS kode_produk, 
                          master_data.nama_barang, 
                          master_data.id_kategori,
                          kategori_barang.nama_kategori, 
                          warna.nama_warna, 
                          jenis_bahan.nama_bahan, 
                          jenis_bahan.warna_bahan,
                          master_data.satuan')
                ->join('master_data',     'master_data.id_barang = stok_barang.id_barang',           'left')
                ->join('kategori_barang', 'kategori_barang.id_kategori = master_data.id_kategori',   'left')
                ->join('warna',           'warna.id_warna = stok_barang.id_warna',                   'left')
                ->join('jenis_bahan',     'jenis_bahan.id_jenis_bahan = stok_barang.id_jenis_bahan', 'left')
                ->findAll();

        // Hitung distribusi stok dan kelompokkan barang
        $habis = 0;
        $menipis = 0;
        $aman = 0;
        $barang_habis = [];
        $barang_menipis = [];
        $barang_aman = [];
        
        foreach ($barangList as $item) {
            $qty = (int) ($item['jumlah_stok'] ?? 0);
            if ($qty <= 0) {
                $habis++;
                $barang_habis[] = $item;
            } elseif ($qty <= 10) {
                $menipis++;
                $barang_menipis[] = $item;
            } else {
                $aman++;
                $barang_aman[] = $item;
            }
        }
        $totalCount = $habis + $menipis + $aman;
        $perc_habis = $totalCount ? round(($habis / $totalCount) * 100, 1) : 0;
        $perc_menipis = $totalCount ? round(($menipis / $totalCount) * 100, 1) : 0;
        $perc_aman = $totalCount ? round(($aman / $totalCount) * 100, 1) : 0;

        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $namaBulan = $bulanIndo[(int)date('m')];

        $currentMonthStart = date('Y-m-01 00:00:00');
        $currentMonthEnd = date('Y-m-t 23:59:59');

        $barangMasukBulan = $masukModel->where('tgl_masuk >=', $currentMonthStart)->where('tgl_masuk <=', $currentMonthEnd)->selectSum('jumlah_masuk')->first()['jumlah_masuk'] ?? 0;
        $barangKeluarBulan = $keluarModel->where('tgl_keluar >=', $currentMonthStart)->where('tgl_keluar <=', $currentMonthEnd)->selectSum('jumlah_keluar')->first()['jumlah_keluar'] ?? 0;
        $stokTersediaBulan = $stokModel->selectSum('jumlah_stok')->first()['jumlah_stok'] ?? 0;
        $stokAwalBulan = $stokTersediaBulan - $barangMasukBulan + $barangKeluarBulan;

        $data = [
            'title' => 'Dashboard',
            'total_barang'  => $stokModel->selectSum('jumlah_stok')->first()['jumlah_stok'] ?? 0,
            'total_masuk'   => $masukModel->selectSum('jumlah_masuk')->first()['jumlah_masuk'] ?? 0,
            'total_keluar'  => $keluarModel->selectSum('jumlah_keluar')->first()['jumlah_keluar'] ?? 0,
            'nama_bulan'    => $namaBulan,
            'barang_masuk_bulan' => (int)$barangMasukBulan,
            'barang_keluar_bulan' => (int)$barangKeluarBulan,
            'stok_tersedia_bulan' => (int)$stokTersediaBulan,
            'stok_awal_bulan'    => (int)$stokAwalBulan,
            'total_user'    => $userModel->countAllResults(),
            'permintaan_menunggu' => $permintaanModel->where('status', 'Menunggu')->countAllResults(),
            'barang' => $barangList,
            'stok_stats' => [
                
                'menipis' => $menipis,
                'aman' => $aman,
                'total' => $totalCount,
                'perc_habis' => $perc_habis,
                'perc_menipis' => $perc_menipis,
                'perc_aman' => $perc_aman,
            ],
            'barang_by_status' => [
                
                'menipis' => $barang_menipis,
                'aman' => $barang_aman,
            ],
            // Get recent transactions to show on dashboard
            'recent_masuk'  => $masukModel->select('barang_masuk.*, master_data.nama_barang')
                                          ->join('master_data', 'master_data.id_barang = barang_masuk.id_barang')
                                          ->orderBy('tgl_masuk', 'DESC')
                                          ->limit(5)->find(),
            'recent_keluar' => $keluarModel->select('barang_keluar.*, master_data.nama_barang')
                                           ->join('master_data', 'master_data.id_barang = barang_keluar.id_barang')
                                           ->orderBy('tgl_keluar', 'DESC')
                                           ->limit(5)->find(),

            // Data bulanan untuk grafik (6 bulan terakhir)
            'monthly_masuk'  => $masukModel
                ->select("DATE_FORMAT(tgl_masuk, '%Y-%m') as bulan, SUM(jumlah_masuk) as total")
                ->where('tgl_masuk >=', date('Y-m-d', strtotime('-5 months', strtotime(date('Y-m-01')))))
                ->groupBy("DATE_FORMAT(tgl_masuk, '%Y-%m')")
                ->orderBy('bulan', 'ASC')
                ->findAll(),
            'monthly_keluar' => $keluarModel
                ->select("DATE_FORMAT(tgl_keluar, '%Y-%m') as bulan, SUM(jumlah_keluar) as total")
                ->where('tgl_keluar >=', date('Y-m-d', strtotime('-5 months', strtotime(date('Y-m-01')))))
                ->groupBy("DATE_FORMAT(tgl_keluar, '%Y-%m')")
                ->orderBy('bulan', 'ASC')
                ->findAll(),
            
            // Employee specific request history and stats
            'total_permintaan_karyawan' => $permintaanModel->where('id_user', session()->get('id_user'))->countAllResults(),
            'permintaan_menunggu_karyawan' => $permintaanModel->where('id_user', session()->get('id_user'))->where('status', 'Menunggu')->countAllResults(),
            'permintaan_disetujui_karyawan' => $permintaanModel->where('id_user', session()->get('id_user'))->where('status', 'Disetujui')->countAllResults(),
            'permintaan_ditolak_karyawan' => $permintaanModel->where('id_user', session()->get('id_user'))->where('status', 'Ditolak')->countAllResults(),
            'total_qty_permintaan_karyawan' => $permintaanModel->where('id_user', session()->get('id_user'))->selectSum('jumlah_permintaan')->first()['jumlah_permintaan'] ?? 0,
            'recent_permintaan_karyawan' => $permintaanModel->select('permintaan_barang.*, master_data.nama_barang')
                                                             ->join('master_data', 'master_data.id_barang = permintaan_barang.id_barang', 'left')
                                                             ->where('permintaan_barang.id_user', session()->get('id_user'))
                                                             ->orderBy('tanggal_request', 'DESC')
                                                             ->limit(5)->find(),
        ];
        $role = session()->get('role');
        $view = match($role) {
            'admin'    => 'role/admin/dashboard',
            'owner'    => 'role/owner/dashboard',
            'produksi' => 'role/produksi/dashboard',
            default    => 'role/produksi/dashboard',
        };
        return view($view, $data);
    }
}
