<?php

namespace App\Services;

use App\Models\Branch;

class BranchService
{
    public function __construct(protected Branch $branch)
    {
    }

    public function getAll(array $filters = [])
    {
        return $this->branch->get();
    }


    public function findById(int $id): Branch
    {
        return $this->branch->findOrFail($id);
    }


    public function create(array $data): Branch
    {
        return $this->branch->create($data);
    }


    public function update(int $id, array $data): Branch
    {
        $branch = $this->findById($id);
        $branch->update($data);
        return $branch->fresh();
    }


    public function delete(int $id): bool
    {
        return $this->findById($id)->delete();
    }

    public function getActiveList(): \Illuminate\Support\Collection
    {
        return $this->branch->where('status', 'active')->pluck('name', 'id');
    }
}
