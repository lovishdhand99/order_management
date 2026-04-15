<?php


namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use App\Traits\ApiResponse;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;


class OrderController extends Controller {

    use ApiResponse;

    protected $service;

    public function __construct(OrderService $service) {
        $this->service = $service;
    }

    public function store(StoreOrderRequest $request) {
        try {
            $order = $this->service->create(auth()->user(), $request->items);

            return $this->success($order, 'Order Created', 201);

        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function index() {
        try {
            return $this->success(
                $this->service->getUserOrders(auth()->id())
            );
        } catch (\Exception $e) {
            return $this->error();
        }
    }


public function update(UpdateOrderRequest $request, $id)
{
    try {
        $order = $this->service->update(
            auth()->user(),
            $id,
            $request->validated()['items']
        );

        return $this->success($order, 'Order Updated');

    } catch (\Exception $e) {
        return $this->error($e->getMessage());
    }
}
}
