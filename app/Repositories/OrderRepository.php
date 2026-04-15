<?php
// app/Repositories/OrderRepository.php

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface {

    public function create(array $data) {
        return Order::create($data);
    }

    public function createItems($orderId, array $items) {
        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }
    }

    public function getUserOrders($userId) {
        return Order::with('items.product')
            ->where('user_id', $userId)
            ->get();
    }
public function findUserOrder(int $userId, int $orderId)
{
    return \App\Models\Order::where('user_id', $userId)
        ->where('id', $orderId)
        ->with('items')
        ->firstOrFail();
}
}