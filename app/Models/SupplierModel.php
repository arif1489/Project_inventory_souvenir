<?php
namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';
    protected $useAutoIncrement = false;
    protected $keyType = 'string';
    protected $returnType = 'array';
    protected $allowedFields = ['id_supplier', 'kode_supplier', 'nama_supplier', 'lokasi'];
}
