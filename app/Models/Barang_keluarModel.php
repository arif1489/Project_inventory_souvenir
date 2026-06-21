<?php
namespace App\Models;

use CodeIgniter\Model;

class Barang_keluarModel extends Model
{
    protected $table          = 'barang_keluar';
    protected $primaryKey     = 'id_keluar';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $allowedFields  = ['tgl_keluar', 'jumlah_keluar', 'id_barang', 'id_warna', 'id_supplier', 'id_user', 'id_jenis_bahan'];
}
