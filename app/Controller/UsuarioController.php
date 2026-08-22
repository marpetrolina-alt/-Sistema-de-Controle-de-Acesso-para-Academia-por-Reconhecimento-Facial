<?php

require_once __DIR__ . "/../Models/Usuario.php";

class UsuarioController
{
    private $model;


    // VERIFICAR SE O USUÁRIO ESTÁ LOGADO

    private function verificarLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario_id'])) {

            header(
                "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/login"
            );

            exit;
        }
    }


    // CONSTRUTOR

    public function __construct($pdo)
    {
        $this->model = new Usuario($pdo);
    }


    // READ - LISTAR USUÁRIOS

    public function index()
    {
        $this->verificarLogin();

        $usuarios = $this->model->listar();

        require_once
            __DIR__ .
            "/../View/usuarios/index.php";
    }


    // UPDATE - EXIBIR FORMULÁRIO DE EDIÇÃO

    public function edit()
    {
        $this->verificarLogin();

        $id = $_GET['id'];

        $usuario = $this->model->buscar($id);

        require
            __DIR__ .
            "/../View/usuarios/edit.php";
    }


    // UPDATE - ATUALIZAR USUÁRIO

    public function update()
    {
        $this->verificarLogin();

        $id = $_POST['id'];

        $dados = [

            'nome' => trim($_POST['nome']),

            'email' => trim($_POST['email']),

            'status' => $_POST['status']

        ];

        $this->model->atualizar(
            $id,
            $dados
        );


        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios"
        );

        exit;
    }


    // DELETE - EXCLUIR USUÁRIO

    public function delete()
    {
        $this->verificarLogin();

        $id = $_GET['id'];

        $this->model->excluir($id);


        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios"
        );

        exit;
    }
}