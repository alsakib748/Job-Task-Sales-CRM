<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductService
{
    public function __construct(protected Product $product)
    {
    }

    public function getAll(array $filters = []): Collection
    {

        return $this->product->get();
    }

    public function findById(int $id): Product
    {
        return $this->product->findOrFail($id);
    }

    public function create(array $data): Product
    {
        return $this->product->create($data);
    }

    public function update(int $id, array $data): Product
    {
        $product = $this->findById($id);
        $product->update($data);
        return $product->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->findById($id)->delete();
    }

    /**
     * Find product by SKU.
     */
    public function findBySku(string $sku): Product
    {
        return $this->product->where('sku', $sku)->firstOrFail();
    }

    // NEW – for API: paginated list
    public function paginateProducts(int $perPage = 15): LengthAwarePaginator
    {
        return $this->product->latest()->paginate($perPage);
    }
}
