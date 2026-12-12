
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';

$baseUrl = '/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Usuários - Academia</title>

    <link rel="stylesheet"
          href="<?= $baseUrl ?>/css/alunos.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="alunos-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                🏋
            </div>

            <h2>Academia</h2>

            <span>Sistema de Controle</span>

        </div>

        <nav class="menu">

            <a href="<?= $baseUrl ?>/dashboard">

                <i class="bi bi-house-door-fill"></i>

                Dashboard

            </a>

            <a href="<?= $baseUrl ?>/alunos">

                <i class="bi bi-people-fill"></i>

                Alunos

            </a>

            <a href="<?= $baseUrl ?>/usuarios"
               class="active">

                <i class="bi bi-person-badge-fill"></i>

                Usuários

            </a>

            <a href="#">

                <i class="bi bi-camera-fill"></i>

                Reconhecimento

            </a>

            <a href="#">

                <i class="bi bi-bar-chart-fill"></i>

                Relatórios

            </a>

        </nav>

        <div class="logout">

            <a href="<?= $baseUrl ?>/logout">

                <i class="bi bi-box-arrow-right"></i>

                Sair

            </a>

        </div>

    </aside>


    <!-- CONTEÚDO -->

    <main class="content">

        <header class="topbar">

            <div>

                <h1>Usuários</h1>

                <p>
                    Gerencie os usuários que possuem acesso ao sistema.
                </p>

            </div>

            <div class="user">

                <i class="bi bi-person-circle"></i>

                <span>
                    <?= htmlspecialchars($nomeUsuario) ?>
                </span>

            </div>

        </header>


        <!-- ÁREA DA LISTA -->

        <section class="students-panel">

            <?php if (isset($_SESSION['sucesso'])): ?>

                <div class="alert alert-success">

                    <i class="bi bi-check-circle-fill"></i>

                    <?= htmlspecialchars($_SESSION['sucesso']) ?>

                </div>

                <?php unset($_SESSION['sucesso']); ?>

            <?php endif; ?>


            <div class="panel-header">

                <div>

                    <h2>Lista de Usuários</h2>

                    <p>
                        Usuários cadastrados no sistema.
                    </p>

                </div>

                <a
                    href="<?= $baseUrl ?>/usuarios/create"
                    class="btn-primary"
                >

                    <i class="bi bi-person-plus-fill"></i>

                    Cadastrar Usuário

                </a>

            </div>


            <!-- TABELA -->

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Nome</th>

                            <th>E-mail</th>

                            <th>Status</th>

                            <th>Ações</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if (empty($usuarios)): ?>

                            <tr>

                                <td colspan="5" class="empty">

                                    <i class="bi bi-people"></i>

                                    <strong>
                                        Nenhum usuário cadastrado
                                    </strong>

                                    <span>
                                        Não existem usuários cadastrados no sistema.
                                    </span>

                                </td>

                            </tr>


                        <?php else: ?>


                            <?php foreach ($usuarios as $usuario): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars((string) $usuario['id']) ?>
                                    </td>

                                    <td class="student-name">

                                        <i class="bi bi-person-circle"></i>

                                        <?= htmlspecialchars($usuario['nome']) ?>

                                    </td>

                                    <td>
                                        <?= htmlspecialchars($usuario['email']) ?>
                                    </td>

                                    <td>

                                        <?php if ($usuario['status'] === 'ATIVO'): ?>

                                            <span class="status-active">

                                                <i class="bi bi-circle-fill"></i>

                                                Ativo

                                            </span>

                                        <?php else: ?>

                                            <span class="status-inactive">

                                                <i class="bi bi-circle-fill"></i>

                                                Inativo

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td class="actions">

                                        <a
                                            href="<?= $baseUrl ?>/usuarios/edit?id=<?= urlencode((string) $usuario['id']) ?>"
                                            class="btn-edit"
                                            title="Editar usuário"
                                        >

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        <a
                                            href="<?= $baseUrl ?>/usuarios/delete?id=<?= urlencode((string) $usuario['id']) ?>"
                                            class="btn-delete"
                                            title="Excluir usuário"
                                            onclick="return confirm('Tem certeza que deseja excluir este usuário?')"
                                        >

                                            <i class="bi bi-trash3-fill"></i>

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>


                        <?php endif; ?>


                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>

</html>
