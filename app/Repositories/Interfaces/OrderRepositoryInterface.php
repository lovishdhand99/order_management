<?php

namespace App\Repositories\Interfaces;

interface OrderRepositoryInterface {
    public function create(array $data);
    public function createItems($orderId, array $items);
    public function getUserOrders($userId);
    public function findUserOrder(int $userId, int $orderId);
}