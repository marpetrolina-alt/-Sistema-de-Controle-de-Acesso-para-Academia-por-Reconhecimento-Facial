<?php

class Database
{
    public static function conectar()
    {
        try {

            if ($_SERVER['SERVER_NAME'] === 'localhost') {

                // Ambiente de desenvolvimento
                $host = 'localhost';
                $dbname = 'academia';
                $usuario = 'root';
                $senha = '';

            } else {

                // Ambiente de produção - InfinityFree
                $host = 'sql110.infinityfree.com';
                $dbname = 'if0_42854259if0_42854259';
                $usuario = 'if0_42854259';
                $senha = 'COLOQUE_SUA_SENHA_AQUI';
            }

            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $usuario,
                $senha
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $pdo;

        } catch (PDOException $e) {

            die(
                "Erro na conexão com o banco de dados: "
                . $e->getMessage()
            );
        }
    }
}