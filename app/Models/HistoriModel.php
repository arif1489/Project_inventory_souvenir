<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoriModel extends Model
{
    protected $table            = 'histori_barang';
    protected $primaryKey       = 'id_histori';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['tipe_barang', 'aksi', 'detail', 'nama_user', 'created_at'];

    public function __construct()
    {
        parent::__construct();
        $this->checkAndCreateTable();
    }

    private function checkAndCreateTable()
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists($this->table)) {
            $forge = \Config\Database::forge();
            $forge->addField([
                'id_histori' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true
                ],
                'tipe_barang' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50'
                ],
                'aksi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50'
                ],
                'detail' => [
                    'type' => 'TEXT'
                ],
                'nama_user' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '100'
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true
                ]
            ]);
            $forge->addKey('id_histori', true);
            $forge->createTable($this->table);
        }
    }
}
