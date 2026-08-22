Sistema de Controle de Acesso para Academia por Reconhecimento Facial
Descrição do Projeto

Este projeto consiste no desenvolvimento de um sistema de controle de acesso para uma academia, com o objetivo de realizar o cadastro e o gerenciamento de alunos e usuários, além de futuramente controlar a entrada dos alunos por meio de reconhecimento facial.

O sistema está sendo desenvolvido utilizando a arquitetura MVC (Model-View-Controller), buscando organizar o código e separar as responsabilidades entre as diferentes partes da aplicação.

Atualmente, o sistema já possui funcionalidades de autenticação de usuários, dashboard, gerenciamento de alunos e gerenciamento de usuários.

Objetivos

O principal objetivo do projeto é desenvolver um sistema capaz de realizar o cadastro e o gerenciamento de alunos e permitir futuramente o controle de entrada na academia por meio do reconhecimento facial.

Entre os objetivos específicos estão:

Realizar o cadastro de alunos;
Armazenar e consultar os dados dos alunos;
Permitir a atualização dos dados cadastrais;
Permitir a exclusão de cadastros;
Realizar o upload e o gerenciamento das fotos dos alunos;
Gerenciar os usuários do sistema;
Proteger páginas por meio de autenticação de login;
Realizar futuramente o controle de acesso à academia;
Utilizar futuramente o reconhecimento facial para realizar a liberação da entrada;
Organizar o sistema utilizando a arquitetura MVC.
Público-Alvo

O sistema é destinado a academias que desejam realizar o controle de acesso de seus alunos de forma mais organizada e automatizada.

O sistema possui uma área administrativa para o gerenciamento de alunos e usuários.

Funcionalidades Implementadas
Sistema de Login

O sistema possui autenticação de usuários para controlar o acesso às páginas administrativas.

As páginas protegidas verificam se existe uma sessão ativa. Caso o usuário não esteja autenticado, ele é redirecionado para a página de login.

Também está disponível a funcionalidade de logout.

Dashboard

O sistema possui um dashboard como página principal da área administrativa.

O dashboard funciona como ponto central de navegação para as funcionalidades do sistema.

Gerenciamento de Alunos

O sistema conta com operações de CRUD para o gerenciamento dos alunos:

Create (Criar): cadastrar novos alunos;
Read (Ler): consultar e listar alunos cadastrados;
Update (Atualizar): alterar informações dos alunos;
Delete (Excluir): remover alunos do sistema.

Os dados cadastrados incluem:

Nome;
CPF;
Telefone;
E-mail;
Data de nascimento;
Foto do aluno.
Upload de Fotos dos Alunos

O sistema permite o envio de uma foto durante o cadastro do aluno.

As imagens enviadas são armazenadas na pasta:

public/uploads/alunos/

O nome do arquivo da foto é armazenado no banco de dados.

Durante a edição do aluno, o sistema:

Exibe a foto atualmente cadastrada;
Permite selecionar uma nova foto;
Atualiza a foto quando um novo arquivo é enviado;
Mantém a foto anterior caso nenhuma nova foto seja selecionada.

Os formatos de imagem aceitos atualmente são:

JPG;
JPEG;
PNG;
WEBP.
Gerenciamento de Usuários

O sistema também possui uma área para gerenciamento dos usuários.

Atualmente é possível:

Listar usuários;
Editar informações dos usuários;
Alterar o status do usuário;
Excluir usuários.
Funcionalidades Previstas
Controle de Acesso por Reconhecimento Facial

O sistema deverá utilizar o reconhecimento facial para identificar o aluno no momento da entrada na academia.

Após a identificação, o sistema deverá verificar se o aluno possui um cadastro autorizado e, caso esteja autorizado, registrar ou liberar sua entrada.

Esta funcionalidade ainda está prevista para as próximas etapas do desenvolvimento.

Relatórios

Futuramente, o sistema poderá contar com uma área de relatórios relacionada ao controle de acesso e aos dados da academia.

Tecnologias e Arquitetura

O projeto está sendo desenvolvido utilizando:

PHP;
MySQL;
HTML;
CSS;
JavaScript;
Bootstrap Icons;
Arquitetura MVC;
Git;
GitHub.
Arquitetura MVC

A arquitetura MVC é utilizada para organizar o projeto em diferentes responsabilidades:

Model: responsável pelo acesso e manipulação dos dados;
View: responsável pela apresentação das informações ao usuário;
Controller: responsável por intermediar as ações entre o usuário, as Views e os Models.
Estrutura do Projeto

A estrutura principal do projeto está organizada da seguinte forma:

```text
app/
├── Controller/
│   ├── AlunoController.php
│   └── UsuarioController.php
│
├── Model/
│   ├── Aluno.php
│   └── Usuario.php
│
└── View/
    ├── alunos/
    └── usuarios/

core/
├── Database.php
└── Router.php

database/
└── academia.sql

routes/
└── web.php

public/
├── css/
│   ├── alunos.css
│   ├── dashboard.css
│   ├── global.css
│   └── style.css
│
├── uploads/
│   └── alunos/
│
└── index.php
```
Próximas Melhorias

Entre as próximas etapas previstas para o projeto estão: 

Implementação do reconhecimento facial;
Desenvolvimento do controle de acesso dos alunos;
Implementação de relatórios;
Melhorias na interface do sistema;
Criação de um padrão visual moderno e reutilizável para todos os botões do sistema;
Melhorias na responsividade para diferentes tamanhos de tela;
Evolução das funcionalidades administrativas.
Status do Projeto

🚧 Projeto em desenvolvimento.

As funcionalidades de autenticação, gerenciamento de alunos, gerenciamento de usuários e upload de fotos dos alunos já estão implementadas. O módulo de reconhecimento facial e o controle automatizado de acesso serão desenvolvidos nas próximas etapas.