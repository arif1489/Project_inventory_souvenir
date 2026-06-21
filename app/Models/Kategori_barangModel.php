<?php
namespace App\Models;

use CodeIgniter\Model;

class Kategori_barangModel extends Model
{
    protected $table = 'kategori_barang';
    protected $primaryKey = 'id_kategori';
    protected $useAutoIncrement = false;
    protected $keyType = 'string';
    protected $returnType = 'array';
    protected $allowedFields = ['id_kategori', 'nama_kategori'];
}
