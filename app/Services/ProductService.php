<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductService {

    protected $repo;

    public function __construct(ProductRepositoryInterface $repo) {
        $this->repo = $repo;
    }

    public function list(array $filters) {

        $cacheKey = 'products_' . md5(json_encode($filters));

        return Cache::remember($cacheKey, 60, function () use ($filters) {
            return $this->repo->getAll($filters);
        });
    }

    public function create(array $data) {

        DB::beginTransaction();

        try {
            if ($data['price'] < 0) {
                throw new \Exception("Price cannot be negative");
            }

            $product = $this->repo->create($data);

            Cache::flush();

            DB::commit();

            return $product;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $data) {

        DB::beginTransaction();

        try {
            $product = $this->repo->update($id, $data);

            Cache::flush();

            DB::commit();

            return $product;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(int $id) {

        DB::beginTransaction();

        try {
            $this->repo->delete($id);

            Cache::flush();

            DB::commit();

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}