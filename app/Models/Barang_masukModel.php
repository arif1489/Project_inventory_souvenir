<?php
namespace App\Models;

use CodeIgniter\Model;

class Barang_masukModel extends Model
{
    protected $table          = 'barang_masuk';
    protected $primaryKey     = 'id_masuk';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $allowedFields  = ['tgl_masuk', 'jumlah_masuk', 'id_barang', 'id_warna', 'id_supplier', 'id_user', 'id_jenis_bahan'];
}
