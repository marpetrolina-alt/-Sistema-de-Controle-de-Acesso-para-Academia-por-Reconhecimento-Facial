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

    <title>Cadastrar Usuário - Academia</title>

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

                <h1>Cadastrar Usuário</h1>

                <p>Adicione um novo usuário ao sistema.</p>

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
                        Preencha as informações abaixo para cadastrar um novo usuário.
                    </p>

                </div>

            </div>


            <form method="POST"
                  action="/-Sistema-de-Controle-de-Acesso-para-Academia-por-Reconhecimento-Facial/public/usuarios/store"
                  class="student-form">

                <div class="form-grid">


                    <!-- NOME -->

                    <div class="form-group">

                        <label for="nome">
                            Nome completo
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Digite o nome completo"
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
                            placeholder="usuario@email.com"
                            required
                        >

                    </div>


                    <!-- SENHA -->

                    <div class="form-group">

                        <label for="senha">
                            Senha
                        </label>

                        <input
                            type="password"
                            id="senha"
                            name="senha"
                            placeholder="Digite uma senha"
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
                        >

                            <option value="ATIVO">
                                ATIVO
                            </option>

                            <option value="INATIVO">
                                INATIVO
                            </option>

                        </select>

                    </div>


                    <!-- PERFIL -->

                    <div class="form-group">

                        <label for="perfil">
                            Perfil
                        </label>

                        <select
                            id="perfil"
                            name="perfil"
                        >

                            <option value="RECEPCIONISTA">
                                RECEPCIONISTA
                            </option>

                            <option value="ADMIN">
                                ADMIN
                            </option>

                        </select>

                    </div>


                </div>


                <!-- BOTÕES DO FORMULÁRIO -->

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

                        <i class="bi bi-person-plus-fill"></i>

                        Cadastrar Usuário

                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

</body>

</html>