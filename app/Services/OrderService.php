<?php


namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderService {

    protected $repo;

    public function __construct(OrderRepositoryInterface $repo) {
        $this->repo = $repo;
    }

    public function create($user, array $items) {

        DB::beginTransaction();

        try {
            $total = 0;
            $orderItems = [];

            foreach ($items as $item) {

                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product ID: {$product->id}");
                }

                $total += $product->price * $item['quantity'];

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ];
            }

            $order = $this->repo->create([
                'user_id' => $user->id,
                'total_price' => $total
            ]);

            $this->repo->createItems($order->id, $orderItems);

            foreach ($items as $item) {
                Product::where('id', $item['product_id'])
                    ->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return $order->load('items.product');

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getUserOrders(int $userId) {

        try {
            return $this->repo->getUserOrders($userId);

        } catch (\Exception $e) {
            throw $e;
        }
    }


public function update($user, int $orderId, array $items)
{
    DB::beginTransaction();

    try {
        $order = $this->repo->findUserOrder($user->id, $orderId);

        $total = 0;

        $items = collect($items)->sortBy('id');

       
        $orderItems = $order->items()->get()->keyBy('id');

        foreach ($items as $item) {

            $orderItem = $orderItems->get($item['id']);

            if (!$orderItem) {
                throw new \Exception("Order item not found: {$item['id']}");
            }

            $product = Product::lockForUpdate()->findOrFail($orderItem->product_id);

            $oldQty = $orderItem->quantity;
            $newQty = $item['quantity'];

            $difference = $newQty - $oldQty;

            if ($difference > 0) {

                if ($product->stock < $difference) {
                    throw new \Exception("Insufficient stock for product ID: {$product->id}");
                }

                $product->decrement('stock', $difference);

            } else if ($difference < 0) {

                $product->increment('stock', abs($difference));
            }

         
            $orderItem->update([
                'quantity' => $newQty,
                'price' => $product->price
            ]);

            $total += $product->price * $newQty;
        }

        $order->update([
            'total_price' => $total
        ]);

        DB::commit();

        return $order->load('items.product');

    } catch (\Exception $e) {
        DB::rollBack();
        throw $e;
    }
}
}