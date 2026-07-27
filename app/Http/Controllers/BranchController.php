<?php

namespace App\Http\Controllers;

use App\Http\Requests\Branch\StoreBranchRequest;
use App\Http\Requests\Branch\UpdateBranchRequest;
use App\Services\BranchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function __construct(protected BranchService $branchService)
    {
        // $this->middleware('auth');
    }


    public function index()
    {
        $branches = $this->branchService->getAll(); // Returns Collection
        return view('admin.branch.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.branch.create');
    }

    public function store(StoreBranchRequest $request): RedirectResponse
    {
        $this->branchService->create($request->validated());

        return redirect()->route('branch.index')
            ->with('success', 'Branch created successfully.');
    }

    public function edit(int $id)
    {
        $branch = $this->branchService->findById($id);
        return view('admin.branch.edit', compact('branch'));
    }

    public function update(UpdateBranchRequest $request, int $id): RedirectResponse
    {
        $this->branchService->update($id, $request->validated());

        return redirect()->route('branch.index')
            ->with('success', 'Branch updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->branchService->delete($id);

        return redirect()->route('branch.index')
            ->with('success', 'Branch deleted successfully.');
    }
}
