<?php

namespace Odemd\DummyOnlineStore\Controllers;

use Odemd\DummyOnlineStore\Helpers\Response;
use Odemd\DummyOnlineStore\Services\OrderService;

class OrderController
{
    public function store(): void
    {
        try {

            $data = json_decode(
                file_get_contents('php://input'),
                true
            );

            $service = new OrderService();

            $orderId = $service->createOrder($data);

            Response::json([
                'success' => true,
                'order_id' => $orderId
            ], 201);
        } catch (\Exception $e) {

            Response::json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
