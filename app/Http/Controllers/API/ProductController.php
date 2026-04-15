<?php



namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;

class ProductController extends Controller {

    use ApiResponse;

    protected $service;

    public function __construct(ProductService $service) {
        $this->service = $service;
    }

    public function index(Request $request) {
        try {
            return $this->success($this->service->list($request->all()));
        } catch (\Exception $e) {
            return $this->error();
        }
    }

    public function store(StoreProductRequest $request) {
        try {
            return $this->success(
                $this->service->create($request->validated()),
                'Product Created',
                201
            );
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function update($id, StoreProductRequest $request) {
        try {
            return $this->success(
                $this->service->update($id, $request->validated()),
                'Product Updated'
            );
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function destroy($id) {
        try {
            $this->service->delete($id);

            return $this->success(null, 'Product Deleted');
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
