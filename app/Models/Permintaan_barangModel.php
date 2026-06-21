<?php
namespace App\Models;

use CodeIgniter\Model;

class Permintaan_barangModel extends Model
{
    protected $table = 'permintaan_barang';
    protected $primaryKey = 'id_permintaan';
    protected $allowedFields = ['id_user', 'id_barang', 'jumlah_permintaan', 'satuan', 'tanggal_request', 'status', 'keterangan'];
}
