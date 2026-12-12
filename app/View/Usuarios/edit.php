<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Usuário';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Usuário - Academia</title>

    <link rel="stylesheet"
          href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/css/alunos.css">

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

            <a href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/dashboard">

                <i class="bi bi-house-door-fill"></i>

                Dashboard

            </a>

            <a href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/alunos">

                <i class="bi bi-people-fill"></i>

                Alunos

            </a>

            <a href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios"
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

            <a href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/logout">

                <i class="bi bi-box-arrow-right"></i>

                Sair

            </a>

        </div>

    </aside>


    <!-- CONTEÚDO -->

    <main class="content">

        <header class="topbar">

            <div>

                <h1>Editar Usuário</h1>

                <p>Atualize os dados do usuário.</p>

            </div>

            <div class="user">

                <i class="bi bi-person-circle"></i>

                <span>
                    <?= htmlspecialchars($nomeUsuario) ?>
                </span>

            </div>

        </header>


        <!-- FORMULÁRIO -->

        <section class="students-panel">

  

        <?php if (isset($_SESSION['erro'])): ?>

        <div class="alert alert-danger">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <?= htmlspecialchars($_SESSION['erro']) ?>

        </div>

        <?php unset($_SESSION['erro']); ?>

    <?php endif; ?>

            <div class="panel-header">

                <div>

                    <h2>Dados do Usuário</h2>

                    <p>
                        Altere as informações abaixo.
                    </p>

                </div>

            </div>


            <form method="POST"
                  action="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/update"
                  class="student-form">

                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($usuario['id']) ?>"
                >

                <div class="form-grid">

                    <!-- NOME -->

                    <div class="form-group">

                        <label for="nome">
                            Nome
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="<?= htmlspecialchars($usuario['nome']) ?>"
                            required
                        >

                    </div>


                    <!-- E-MAIL -->

                    <div class="form-group">

                        <label for="email">
                            E-mail
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= htmlspecialchars($usuario['email']) ?>"
                            required
                        >

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label for="status">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                        >

                            <option
                                value="ATIVO"
                                <?= $usuario['status'] === 'ATIVO' ? 'selected' : '' ?>
                            >
                                Ativo
                            </option>

                            <option
                                value="INATIVO"
                                <?= $usuario['status'] === 'INATIVO' ? 'selected' : '' ?>
                            >
                                Inativo
                            </option>

                        </select>

                    </div>

                </div>


                <div class="form-actions">

                    <a
                        href="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios"
                        class="btn-secondary"
                    >

                        <i class="bi bi-arrow-left"></i>

                        Voltar

                    </a>


                    <button
                        type="submit"
                        class="btn-primary"
                    >

                        <i class="bi bi-check-lg"></i>

                        Salvar Alterações

                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

</body>

</html>