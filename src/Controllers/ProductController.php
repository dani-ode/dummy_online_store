<?php

namespace Odemd\DummyOnlineStore\Controllers;

use Odemd\DummyOnlineStore\Database\Database;
use Odemd\DummyOnlineStore\Helpers\Response;

class ProductController
{
    public function index(): void
    {
        $db = Database::getConnection();

        $stmt = $db->query("
            SELECT *
            FROM products
            ORDER BY id DESC
        ");

        Response::json($stmt->fetchAll());
    }

    public function store(): void
    {
        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        $db = Database::getConnection();

        $stmt = $db->prepare("
            INSERT INTO products(name, price, stock)
            VALUES(?, ?, ?)
        ");

        $stmt->execute([
            $data['name'],
            $data['price'],
            $data['stock']
        ]);

        Response::json([
            'message' => 'Product created'
        ], 201);
    }
}
