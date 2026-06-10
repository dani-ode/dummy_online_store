<?php

use Odemd\DummyOnlineStore\Controllers\ProductController;
use Odemd\DummyOnlineStore\Controllers\OrderController;
use Odemd\DummyOnlineStore\Helpers\Response;

$uri = parse_url(
    $_SERVER['REQUEST_URI'],
    PHP_URL_PATH
);

$method = $_SERVER['REQUEST_METHOD'];

if ($uri === '/api/products' && $method === 'GET') {
    (new ProductController())->index();
}

if ($uri === '/api/products' && $method === 'POST') {
    (new ProductController())->store();
}

if ($uri === '/api/orders' && $method === 'POST') {
    (new OrderController())->store();
}

Response::json([
    'message' => 'Not Found'
], 404);
