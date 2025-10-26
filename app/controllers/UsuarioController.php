<?php
// UsuarioController.php

namespace App\Controllers;

use Leaf\Controller;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function index()
    {
        $model = new Usuario();
        $usuarios = $model->all();
        return $this->view('usuarios.index', compact('usuarios'));
    }

    public function form($id = null)
    {
        $model = new Usuario();
        $usuario = null;

        if ($id) {
            $usuario = $model->busca($id);
        }

        return $this->view('usuarios.formulario', compact('usuario'));
    }

    public function store()
    {
        $model = new Usuario();

        $id = $_POST['id'] ?? null;
        $data = [
            'nome' => $_POST['nome'] ?? '',
            'usuario' => $_POST['usuario'] ?? '',
            'email' => $_POST['email'] ?? '',
            'senha' => $_POST['senha'] ?? '',
        ];

        $confirmarSenha = $_POST['confirmarSenha'] ?? '';

        // Validação
        if (empty($data['senha'])) {
            echo "<script>alert('Senha é obrigatória!'); window.history.back();</script>";
            exit;
        }

        if ($data['senha'] !== $confirmarSenha) {
            echo "<script>alert('As senhas não conferem!'); window.history.back();</script>";
            exit;
        }

        try {
            if ($id) {
                $model->atualizar($id, $data);
            } else {
                $model->criar($data);
            }
            
            return response()->redirect('/usuarios');
            
        } catch (\Exception $e) {
            echo "<script>alert('Erro ao salvar: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
            exit;
        }
    }

    public function delete($id)
    {
        $model = new Usuario();
        try {
            $model->deletar($id);
        } catch (\Exception $e) {
            echo "<script>alert('Erro ao deletar: " . addslashes($e->getMessage()) . "');</script>";
        }
        return response()->redirect('/usuarios');
    }
}