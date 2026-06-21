<?php
namespace App\Models;

use CodeIgniter\Model;

class Stok_barangModel extends Model
{
    protected $table          = 'stok_barang';
    protected $primaryKey     = 'id_stok';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    // Columns: id_stok, id_barang, jumlah_stok, id_warna, id_jenis_bahan, last_updated
    // No id_kategori, id_supplier, id_user, or keterangan in stok_barang table
    protected $allowedFields  = ['id_barang', 'jumlah_stok', 'id_warna', 'id_jenis_bahan', 'last_updated'];
}
