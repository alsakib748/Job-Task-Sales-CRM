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

    public function getAll(array $filters = []): LengthAwarePaginator|Collection
    {
        // return $this->product
        //     ->when(!empty($filters['status']), fn($q) => $q->where('status', $filters['status']))
        //     ->when(!empty($filters['search']), fn($q) => $q->where('name', 'like', "%{$filters['search']}%"))
        //     ->latest()
        //     ->paginate($filters['per_page'] ?? 15);
        return $this->product
            ->get();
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
}
