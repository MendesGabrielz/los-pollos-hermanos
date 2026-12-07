<?php

session_start();

spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/los-pollos-tech';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
if (empty($uri)) {
    $uri = '/';
}

$rotas = [

    '/'                   => ['controller' => 'HomeController',       'metodo' => 'index'],
    '/sobre'              => ['controller' => 'SobreController',      'metodo' => 'index'],
    '/equipe'             => ['controller' => 'EquipeController',     'metodo' => 'index'],

    '/servicos'           => ['controller' => 'ServicosController',   'metodo' => 'index'],
    '/servicos/ver'       => ['controller' => 'ServicosController',   'metodo' => 'ver'],

    '/relatorios'         => ['controller' => 'RelatoriosController', 'metodo' => 'index'],
    '/relatorios/ver'     => ['controller' => 'RelatoriosController', 'metodo' => 'ver'],
    '/relatorios/acesso'  => ['controller' => 'RelatoriosController', 'metodo' => 'acesso'],
    '/relatorios/sair'    => ['controller' => 'RelatoriosController', 'metodo' => 'sair'],

    '/contato'            => ['controller' => 'ContatoController',    'metodo' => 'index'],

];

if (array_key_exists($uri, $rotas)) {
    $controllerName = $rotas[$uri]['controller'];
    $metodo = $rotas[$uri]['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
