<?php
// Usuario.php (Model) - CORRIGIDO

namespace App\Models;

use Leaf\Db;

class Usuario
{
    protected $db;
    protected $table = 'usuario';

    public function __construct()
    {
        $this->db = new Db();
    }

    public function all()
    {
        return $this->db->select($this->table)->all();
    }

    public function busca($id)
    {
        return $this->db->select($this->table)->where('id', $id)->first();
    }

    public function criar($data)
    {
        $data['senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);
        return $this->db->insert($this->table)->params($data)->execute();
    }

    public function atualizar($id, $data)
    {
        // Não atualiza senha vazia
        if (empty($data['senha'])) {
            unset($data['senha']);
        } else {
            $data['senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);
        }
        
        return $this->db->update($this->table)
            ->params($data)
            ->where('id', $id)
            ->execute();
    }

    public function deletar($id)
    {
        return $this->db->delete($this->table)->where('id', $id)->execute();
    }
}