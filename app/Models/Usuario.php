<?php

class Usuario
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    // CREATE - Cadastrar novo usuário

    public function cadastrar($dados)
    {
        $sql = "INSERT INTO usuarios (
                    nome,
                    email,
                    senha,
                    status,
                    perfil
                )
                VALUES (
                    :nome,
                    :email,
                    :senha,
                    :status,
                    :perfil
                )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':email' => $dados['email'],
            ':senha' => $dados['senha'],
            ':status' => $dados['status'],
            ':perfil' => $dados['perfil']
        ]);
    }


    // Buscar usuário pelo e-mail
    // Usado pelo sistema de login

    public function buscarPorEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(
            ':email',
            $email
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // READ - Listar usuários

    public function listar()
    {
        $sql = "SELECT id, nome, email, status
                FROM usuarios
                ORDER BY id ASC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // READ - Buscar usuário pelo ID

    public function buscar($id)
    {
        $sql = "SELECT id, nome, email, status
                FROM usuarios
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // UPDATE - Atualizar usuário

    public function atualizar($id, $dados)
    {
        $sql = "UPDATE usuarios
                SET nome = :nome,
                    email = :email,
                    status = :status
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':email' => $dados['email'],
            ':status' => $dados['status'],
            ':id' => $id
        ]);
    }


    // DELETE - Excluir usuário

    public function excluir($id)
    {
        $sql = "DELETE FROM usuarios
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}