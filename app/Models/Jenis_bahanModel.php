<?php
namespace App\Models;

use CodeIgniter\Model;

class Jenis_bahanModel extends Model
{
    protected $table          = 'jenis_bahan';
    protected $primaryKey     = 'id_jenis_bahan';
    protected $useAutoIncrement = false;
    protected $keyType        = 'string';
    protected $returnType     = 'array';
    // DB column is 'warna_bahan', not 'warna'
    protected $allowedFields  = ['id_jenis_bahan', 'nama_bahan', 'warna_bahan'];
}
