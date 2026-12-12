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

    // VERIFICAR SE O USUÁRIO É ADMINISTRADOR

    private function verificarAdmin()
    {
       if (
        !isset($_SESSION['usuario_perfil']) ||
        $_SESSION['usuario_perfil'] !== 'ADMIN'
    ) {

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/dashboard"
        );

        exit;
    }
}

    // CONSTRUTOR

    public function __construct($pdo)
    {
        $this->model = new Usuario($pdo);
    }

    // CREATE - EXIBIR FORMULÁRIO DE CADASTRO

public function create()
{
    $this->verificarLogin();

    $this->verificarAdmin();

    require __DIR__ . "/../View/usuarios/create.php";
}
// CREATE - SALVAR NOVO USUÁRIO

public function store()
{
    $this->verificarLogin();

    $this->verificarAdmin();


    // PEGAR OS DADOS DO FORMULÁRIO

    $nome = trim($_POST['nome'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $senha = $_POST['senha'] ?? '';

    $status = $_POST['status'] ?? '';

    $perfil = $_POST['perfil'] ?? '';


    // VALIDAR NOME

    if ($nome === '') {

        $_SESSION['erro'] =
            'O nome é obrigatório.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/create"
        );

        exit;
    }


    // VALIDAR E-MAIL

    if ($email === '') {

        $_SESSION['erro'] =
            'O e-mail é obrigatório.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/create"
        );

        exit;
    }


    // VALIDAR FORMATO DO E-MAIL

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $_SESSION['erro'] =
            'Digite um e-mail válido.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/create"
        );

        exit;
    }

    // VERIFICAR SE O E-MAIL JÁ ESTÁ CADASTRADO

$usuarioExistente = $this->model->buscarPorEmail($email);

if ($usuarioExistente) {

    $_SESSION['erro'] =
        'Já existe um usuário cadastrado com este e-mail.';

    header(
        "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/create"
    );

    exit;
}

    // VALIDAR SENHA

    if ($senha === '') {

        $_SESSION['erro'] =
            'A senha é obrigatória.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/create"
        );

        exit;
    }


    // VALIDAR TAMANHO DA SENHA

    if (strlen($senha) < 6) {

        $_SESSION['erro'] =
            'A senha deve ter pelo menos 6 caracteres.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/create"
        );

        exit;
    }


    // VALIDAR STATUS

    $statusPermitidos = [
        'ATIVO',
        'INATIVO'
    ];

    if (!in_array($status, $statusPermitidos, true)) {

        $_SESSION['erro'] =
            'Status inválido.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/create"
        );

        exit;
    }


    // VALIDAR PERFIL

    $perfisPermitidos = [
        'ADMIN',
        'RECEPCIONISTA'
    ];

    if (!in_array($perfil, $perfisPermitidos, true)) {

        $_SESSION['erro'] =
            'Perfil inválido.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/create"
        );

        exit;
    }


    // PREPARAR DADOS PARA CADASTRO

    $dados = [

        'nome' => $nome,

        'email' => $email,

        'senha' => password_hash(
            $senha,
            PASSWORD_DEFAULT
        ),

        'status' => $status,

        'perfil' => $perfil

    ];


    // CADASTRAR USUÁRIO

    $this->model->cadastrar($dados);


    // MENSAGEM DE SUCESSO

    $_SESSION['sucesso'] =
        'Usuário cadastrado com sucesso!';


    // REDIRECIONAR PARA A LISTA

    header(
        "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios"
    );

    exit;
}

    // READ - LISTAR USUÁRIOS

    public function index()
    {
        $this->verificarLogin();

        $this->verificarAdmin();

        $usuarios = $this->model->listar();

        require_once
            __DIR__ .
            "/../View/usuarios/index.php";
    }


    // UPDATE - EXIBIR FORMULÁRIO DE EDIÇÃO

    public function edit()
{
    $this->verificarLogin();

    $this->verificarAdmin();


    $id = $_GET['id'];


    // SE HOUVER DADOS ENVIADOS ANTERIORMENTE
    // APÓS UMA VALIDAÇÃO COM ERRO, USA ESSES DADOS

    if (isset($_SESSION['dados_usuario'])) {

        $usuario = $_SESSION['dados_usuario'];

        unset($_SESSION['dados_usuario']);

    } else {

        // BUSCA OS DADOS ATUAIS NO BANCO

        $usuario = $this->model->buscar($id);
    }


    require
        __DIR__ .
        "/../View/usuarios/edit.php";
}

    // UPDATE - ATUALIZAR USUÁRIO

   public function update()
{
    $this->verificarLogin();

    $this->verificarAdmin();


    $id = $_POST['id'];

    $nome = trim($_POST['nome']);

    $email = trim($_POST['email']);

    $status = $_POST['status'] ?? '';

    $_SESSION['dados_usuario'] = [

    'id' => $id,

    'nome' => $nome,

    'email' => $email,

    'status' => $status

];


    // VALIDA NOME

    if (empty($nome)) {

        $_SESSION['erro'] =
            'O nome é obrigatório.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/edit?id="
            . $id
        );

        exit;
    }


    // VALIDA E-MAIL

    if (empty($email)) {

        $_SESSION['erro'] =
            'O e-mail é obrigatório.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/edit?id="
            . $id
        );

        exit;
    }


    // VERIFICA FORMATO DO E-MAIL

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $_SESSION['erro'] =
            'Informe um endereço de e-mail válido.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/edit?id="
            . $id
        );

        exit;
    }


    // VALIDA STATUS

    $statusPermitidos = [
        'ATIVO',
        'INATIVO'
    ];

    if (!in_array(
        $status,
        $statusPermitidos,
        true
    )) {

        $_SESSION['erro'] =
            'Status inválido.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/edit?id="
            . $id
        );

        exit;
    }


    // VERIFICA SE O E-MAIL JÁ PERTENCE A OUTRO USUÁRIO

    $usuarioExistente =
        $this->model->buscarPorEmail($email);

    if (
        $usuarioExistente &&
        $usuarioExistente['id'] != $id
    ) {

        $_SESSION['erro'] =
            'Já existe outro usuário cadastrado com este e-mail.';

        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/edit?id="
            . $id
        );

        exit;
    }


    // DADOS PARA ATUALIZAÇÃO

    $dados = [

        'nome' => $nome,

        'email' => $email,

        'status' => $status

    ];


    // ATUALIZA USUÁRIO

    $this->model->atualizar(
        $id,
        $dados
    );
 

// LIMPA OS DADOS TEMPORÁRIOS DO FORMULÁRIO

     unset($_SESSION['dados_usuario']);

    // MENSAGEM DE SUCESSO

    $_SESSION['sucesso'] =
        'Usuário atualizado com sucesso!';


    header(
        "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios"
    );

    exit;
}


    // DELETE - EXCLUIR USUÁRIO

    public function delete()
    {
        $this->verificarLogin();
        $this->verificarAdmin();

        $id = $_GET['id'];

        $this->model->excluir($id);


        header(
            "Location: /-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios"
        );

        exit;
    }
}