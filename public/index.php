<?php

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

function views(string $name, array $data = [])
{
    extract($data);
    require __DIR__ . '/../views/' . $name . '.php';
}

function src(string $name)
{
    require __DIR__ . '/../src/' . $name . '.php';
}

switch ($request) {
    case '/':
        views('home');
        break;
    case '/login':
        views('login');
        break;
    case '/registration':
        views('registration');
        break;
    case '/dashboard':
        views('dashboard');
        break;
    case '/sign-in':
        src('login');
        break;
    case '/sign-up':
        src('registration');
        break;
    case '/logout':
        src('logout');
        break;
    default:
        http_response_code(404);
        echo "Not found";
}
