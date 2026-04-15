<?php
namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface {

    public function getAll($filters) {
        $query = Product::query();

        if (!empty($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%");
        }

        if (!empty($filters['sort'])) {
            $query->orderBy('price', $filters['sort']);
        }

        return $query->paginate(10);
    }

    public function find($id) {
        return Product::findOrFail($id);
    }

    public function create(array $data) {
        return Product::create($data);
    }

    public function update($id, array $data) {
        $product = $this->find($id);
        $product->update($data);
        return $product;
    }

    public function delete($id) {
        return Product::destroy($id);
    }
}