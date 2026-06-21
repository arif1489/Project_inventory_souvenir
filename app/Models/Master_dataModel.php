<?php
namespace App\Models;

use CodeIgniter\Model;

class Master_dataModel extends Model
{
    protected $table          = 'master_data';
    protected $primaryKey     = 'id_barang';
    protected $useAutoIncrement = false;
    protected $keyType        = 'string';
    protected $returnType     = 'array';
    // Added id_kategori to allowedFields to match DB schema
    protected $allowedFields  = ['id_barang', 'kode_barang', 'nama_barang', 'id_kategori', 'satuan'];
}
