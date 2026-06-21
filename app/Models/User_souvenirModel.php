<?php
namespace App\Models;

use CodeIgniter\Model;

class User_souvenirModel extends Model
{
    protected $table = 'user_souvenir';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['id_user', 'nama_user', 'password', 'role', 'foto_profil'];
}
