<?php

namespace Odemd\DummyOnlineStore\Services;

use Exception;
use Odemd\DummyOnlineStore\Database\Database;

class OrderService
{
    public function createOrder(array $data): int
    {
        $db = Database::getConnection();

        $productId = $data['product_id'];
        $qty = $data['qty'];

        $db->beginTransaction();

        try {

            $stmt = $db->prepare("
                SELECT *
                FROM products
                WHERE id = ?
                FOR UPDATE
            ");

            $stmt->execute([$productId]);

            $product = $stmt->fetch();

            if (!$product) {
                throw new Exception('Product not found');
            }

            if ($product['stock'] < $qty) {
                throw new Exception('Insufficient stock');
            }

            $stmt = $db->prepare("
                UPDATE products
                SET stock = stock - ?
                WHERE id = ?
            ");

            $stmt->execute([
                $qty,
                $productId
            ]);

            $totalPrice = $product['price'] * $qty;

            $stmt = $db->prepare("
                INSERT INTO orders(total_price)
                VALUES(?)
            ");

            $stmt->execute([$totalPrice]);

            $orderId = $db->lastInsertId();

            $stmt = $db->prepare("
                INSERT INTO order_items(
                    order_id,
                    product_id,
                    qty,
                    price
                )
                VALUES(?, ?, ?, ?)
            ");

            $stmt->execute([
                $orderId,
                $productId,
                $qty,
                $product['price']
            ]);

            $db->commit();

            return (int)$orderId;
        } catch (Exception $e) {

            $db->rollBack();

            throw $e;
        }
    }
}
