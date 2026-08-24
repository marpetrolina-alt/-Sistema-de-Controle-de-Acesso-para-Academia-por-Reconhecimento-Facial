<?php

// Rotas de alunos

$router->get(
    '/alunos',
    'AlunoController@index'
);

$router->get(
    '/alunos/create',
    'AlunoController@create'
);

$router->post(
    '/alunos/store',
    'AlunoController@store'
);

$router->get(
    '/alunos/edit',
    'AlunoController@edit'
);

$router->post(
    '/alunos/update',
    'AlunoController@update'
);

$router->get(
    '/alunos/delete',
    'AlunoController@delete'
);


// Rotas de usuários

$router->get(
    '/usuarios',
    'UsuarioController@index'
);

$router->get(
    '/usuarios/create',
    'UsuarioController@create'
);  

$router->post(
    '/usuarios/store',
    'UsuarioController@store'
);

$router->get(
    '/usuarios/edit',
    'UsuarioController@edit'
);

$router->post(
    '/usuarios/update',
    'UsuarioController@update'
);

$router->get(
    '/usuarios/delete',
    'UsuarioController@delete'
);


// Dashboard

$router->get(
    '/dashboard',
    'DashboardController@index'
);


// Rotas de autenticação

$router->get(
    '/login',
    'AuthController@login'
);

$router->post(
    '/login/autenticar',
    'AuthController@autenticar'
);

$router->get(
    '/logout',
    'AuthController@logout'
);