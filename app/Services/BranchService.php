<?php

namespace App\Services;

use App\Models\Branch;

class BranchService
{
    public function __construct(protected Branch $branch)
    {
    }

    /**
     * Get all branches with optional filters.
     */
    public function getAll(array $filters = [])
    {
        // return $this->branch
        //     ->when(!empty($filters['status']), fn($q) => $q->where('status', $filters['status']))
        //     ->when(!empty($filters['search']), function ($q) use ($filters) {
        //         $q->where('name', 'like', "%{$filters['search']}%")
        //             ->orWhere('code', 'like', "%{$filters['search']}%");
        //     })
        //     ->latest()
        //     ->paginate($filters['per_page'] ?? 15);

        return $this->branch
            ->get();
    }

    /**
     * Find a branch by ID.
     */
    public function findById(int $id): Branch
    {
        return $this->branch->findOrFail($id);
    }

    /**
     * Create a new branch.
     */
    public function create(array $data): Branch
    {
        return $this->branch->create($data);
    }

    /**
     * Update an existing branch.
     */
    public function update(int $id, array $data): Branch
    {
        $branch = $this->findById($id);
        $branch->update($data);
        return $branch->fresh();
    }

    /**
     * Delete a branch.
     */
    public function delete(int $id): bool
    {
        return $this->findById($id)->delete();
    }

    /**
     * Get a list of all active branches (for dropdowns, etc.).
     */
    public function getActiveList(): \Illuminate\Support\Collection
    {
        return $this->branch->where('status', 'active')->pluck('name', 'id');
    }
}
