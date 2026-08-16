<?php

require_once __DIR__ . "/../Models/Usuario.php";

class UsuarioController
{
    private $model;

    // Verificar se o usuário está logado
    private function verificarLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id'])) {
            header("Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/login");
            exit;
        }
    }

    public function __construct($pdo)
    {
        $this->model = new Usuario($pdo);
    }

    // READ - Listar usuários
    public function index()
    {
        $this->verificarLogin();

        $usuarios = $this->model->listar();

        require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'View' . DIRECTORY_SEPARATOR . 'usuarios' . DIRECTORY_SEPARATOR . 'index.php';
    }

    // UPDATE - Exibir formulário de edição
    public function edit()
    {
        $this->verificarLogin();

        $id = $_GET['id'];

        $usuario = $this->model->buscar($id);

        require __DIR__ . "/../View/usuarios/edit.php";
    }

    // UPDATE - Atualizar usuário
    public function update()
    {
        $this->verificarLogin();

        $id = $_POST['id'];

        $dados = [
            'nome' => trim($_POST['nome']),
            'email' => trim($_POST['email']),
            'status' => $_POST['status']
        ];

        $this->model->atualizar($id, $dados);

        header("Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios");
        exit;
    }

    // DELETE - Excluir usuário
    public function delete()
    {
        $this->verificarLogin();

        $id = $_GET['id'];

        $this->model->excluir($id);

        header("Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios");
        exit;
    }
}