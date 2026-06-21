<?php
namespace App\Models;

use CodeIgniter\Model;

class WarnaModel extends Model
{
    protected $table = 'warna';
    protected $primaryKey = 'id_warna';
    protected $useAutoIncrement = false;
    protected $keyType = 'string';
    protected $returnType = 'array';
    protected $allowedFields = ['id_warna', 'nama_warna'];
}
