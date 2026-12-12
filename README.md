# Sistema de Controle de Acesso para Academia por Reconhecimento Facial

## Descrição do Projeto

Este projeto consiste no desenvolvimento de um sistema de controle de acesso para uma academia, com o objetivo de realizar o cadastro e o gerenciamento de alunos e usuários, além de futuramente controlar a entrada dos alunos por meio de reconhecimento facial.

O sistema está sendo desenvolvido utilizando a arquitetura MVC (Model-View-Controller), buscando organizar o código e separar as responsabilidades entre as diferentes partes da aplicação.

Atualmente, o sistema possui funcionalidades de autenticação de usuários, dashboard, gerenciamento de alunos, gerenciamento de usuários e upload de fotos dos alunos.

Também foram realizadas melhorias na autenticação, na navegação entre as páginas e na apresentação de mensagens de erro, contribuindo para uma experiência de utilização mais consistente.

## Objetivos

O principal objetivo do projeto é desenvolver um sistema capaz de realizar o cadastro e o gerenciamento de alunos e permitir futuramente o controle de entrada na academia por meio do reconhecimento facial.

Entre os objetivos específicos estão:

- Realizar o cadastro de alunos;
- Armazenar e consultar os dados dos alunos;
- Permitir a atualização dos dados cadastrais;
- Permitir a exclusão de cadastros;
- Realizar o upload e o gerenciamento das fotos dos alunos;
- Gerenciar os usuários do sistema;
- Proteger páginas por meio de autenticação de login;
- Implementar o controle de acesso à academia;
- Utilizar futuramente o reconhecimento facial para realizar a liberação da entrada;
- Organizar o sistema utilizando a arquitetura MVC;
- Melhorar a usabilidade, a navegação e a apresentação visual do sistema.

## Público-Alvo

O sistema é destinado a academias que desejam realizar o controle de acesso de seus alunos de forma mais organizada e automatizada.

O sistema possui uma área administrativa para o gerenciamento de alunos e usuários.

## Funcionalidades Implementadas

### 1. Sistema de Login e Autenticação

O sistema possui autenticação de usuários para controlar o acesso às páginas administrativas.

As páginas protegidas verificam se existe uma sessão ativa. Caso o usuário não esteja autenticado, ele é redirecionado para a página de login.

Também está disponível a funcionalidade de logout.

**Melhorias realizadas:**

- Correção do tratamento de credenciais inválidas;
- Exibição da mensagem de erro diretamente na tela de login;
- Redirecionamento adequado após tentativas de autenticação;
- Melhoria na continuidade visual do processo de login.

Quando o usuário informa credenciais incorretas, o sistema apresenta a mensagem de orientação na própria interface, permitindo que os dados sejam corrigidos e uma nova tentativa seja realizada.

### 2. Dashboard

O sistema possui um dashboard como página principal da área administrativa.

O dashboard funciona como ponto central de navegação para as funcionalidades do sistema.

Foram realizados ajustes na navegação para facilitar o acesso aos módulos disponíveis.

### 3. Gerenciamento de Alunos

O sistema conta com operações de CRUD para o gerenciamento dos alunos:

- **Create (Criar):** cadastrar novos alunos;
- **Read (Ler):** consultar e listar alunos cadastrados;
- **Update (Atualizar):** alterar informações dos alunos;
- **Delete (Excluir):** remover alunos do sistema.

Os dados cadastrados incluem:

- Nome;
- CPF;
- Telefone;
- E-mail;
- Data de nascimento;
- Foto do aluno.

### 4. Upload de Fotos dos Alunos

O sistema permite o envio de uma foto durante o cadastro do aluno.

As imagens enviadas são armazenadas na pasta:

`public/uploads/alunos/`

O nome do arquivo da foto é armazenado no banco de dados.

Durante a edição do aluno, o sistema:

- Exibe a foto atualmente cadastrada;
- Permite selecionar uma nova foto;
- Atualiza a foto quando um novo arquivo é enviado;
- Mantém a foto anterior caso nenhuma nova foto seja selecionada.

Os formatos de imagem aceitos atualmente são:

- JPG;
- JPEG;
- PNG;
- WEBP.

### 5. Gerenciamento de Usuários

O sistema também possui uma área para gerenciamento dos usuários.

Atualmente é possível:

- Listar usuários;
- Editar informações dos usuários;
- Alterar o status do usuário;
- Excluir usuários.

Foram realizadas correções nas rotas e nos caminhos de navegação do módulo, permitindo o acesso adequado às páginas administrativas.

### 6. Navegação e Correções de Interface

Durante a evolução do projeto, foram realizados ajustes para melhorar a navegação e a utilização do sistema.

Entre as correções realizadas estão:

- Ajustes nos caminhos dos links entre as páginas;
- Correção do carregamento de arquivos CSS;
- Correção da navegação entre dashboard, alunos e usuários;
- Ajustes no redirecionamento após login e logout;
- Correção da apresentação de mensagens de erro na autenticação.

## Testes Funcionais Realizados

Foram realizados testes para verificar o funcionamento das principais funcionalidades implementadas.

Os testes confirmaram:

- Acesso ao sistema por meio do login;
- Exibição de mensagem ao informar credenciais inválidas;
- Abertura do dashboard;
- Navegação entre as páginas testadas;
- Acesso ao módulo de alunos;
- Acesso ao módulo de usuários;
- Cadastro, edição e exclusão de usuários;
- Encerramento da sessão por meio do logout;
- Retorno à tela de login após sair do sistema.

Os testes realizados demonstraram o funcionamento dos fluxos avaliados.

## Avaliação Heurística de Usabilidade

Foi realizada uma avaliação heurística da interface de login com base nas dez heurísticas de usabilidade de Jakob Nielsen.

A avaliação identificou oportunidades de melhoria na apresentação de mensagens de erro e na experiência de autenticação.

Após a análise, foram implementadas correções relacionadas a:

- **Visibilidade do status do sistema:** a mensagem de credenciais inválidas passou a ser exibida diretamente na tela de login;
- **Reconhecimento, diagnóstico e recuperação de erros:** o usuário consegue visualizar a mensagem, corrigir os dados e realizar uma nova tentativa sem ser encaminhado para uma página branca.

As demais heurísticas foram analisadas e registradas no relatório revisado, incluindo pontos satisfatórios e melhorias sugeridas.

**Observação:** a avaliação heurística apresentada nesta etapa contempla a tela de login. A avaliação das demais interfaces e funcionalidades deverá ser realizada em etapas posteriores.

## Funcionalidades Previstas

### Controle de Acesso por Reconhecimento Facial

O sistema deverá utilizar o reconhecimento facial para identificar o aluno no momento da entrada na academia.

Após a identificação, o sistema deverá verificar se o aluno possui um cadastro autorizado e, caso esteja autorizado, registrar ou liberar sua entrada.

Esta funcionalidade ainda está prevista para as próximas etapas do desenvolvimento.

### Relatórios

Futuramente, o sistema poderá contar com uma área de relatórios relacionada ao controle de acesso e aos dados da academia.

## Tecnologias e Arquitetura

O projeto está sendo desenvolvido utilizando:

- PHP;
- MySQL;
- HTML;
- CSS;
- JavaScript;
- Bootstrap Icons;
- Arquitetura MVC;
- Git;
- GitHub.

### Arquitetura MVC

A arquitetura MVC é utilizada para organizar o projeto em diferentes responsabilidades:

- **Model:** responsável pelo acesso e manipulação dos dados;
- **View:** responsável pela apresentação das informações ao usuário;
- **Controller:** responsável por intermediar as ações entre o usuário, as Views e os Models.

## Estrutura do Projeto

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

## Próximas Melhorias

Entre as próximas etapas previstas para o projeto estão:

- Implementação do reconhecimento facial;
- Desenvolvimento do controle de acesso dos alunos;
- Implementação de relatórios;
- Melhorias na interface do sistema;
- Criação de um padrão visual moderno e reutilizável para todos os botões do sistema;
- Melhorias na responsividade para diferentes tamanhos de tela;
- Avaliação heurística das demais interfaces;
- Evolução das funcionalidades administrativas.

## Status do Projeto

🚧 **Projeto em desenvolvimento.**

As funcionalidades de autenticação, dashboard, gerenciamento de alunos, gerenciamento de usuários, upload de fotos e navegação entre os módulos testados já estão implementadas.

Também foram realizadas correções na autenticação e na navegação, além de testes funcionais e revisão da usabilidade da tela de login.

O módulo de reconhecimento facial e o controle automatizado de acesso serão desenvolvidos nas próximas etapas.

## Equipe

Projeto desenvolvido no âmbito da disciplina **Projeto e Implementação de Sistemas para Web 3**.

- Marcelo Ferreira;
- Ionaldo Alves;
- Anne Louise.