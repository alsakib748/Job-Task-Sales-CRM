<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ProductController extends Controller
{
    public function __construct(protected ProductService $productService)
    {

    }


    public function index()
    {
        // $filters = request()->only(['search', 'status', 'per_page']);
        // $products = $this->productService->getAll($filters);

        $products = $this->productService->getAll();

        return view('admin.product.index', compact('products'));
    }


    public function create()
    {
        return view('admin.product.create');
    }


    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->productService->create($request->validated());

        return redirect()->route('product.index')
            ->with('success', 'Product create successfully');
    }


    public function edit(int $id)
    {
        $product = $this->productService->findById($id);
        return view('admin.product.edit', compact('product'));
    }


    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        $this->productService->update($id, $request->validated());

        return redirect()->route('product.index')
            ->with('success', 'Product update successfully');
    }


    public function destroy(int $id): RedirectResponse
    {
        $this->productService->delete($id);

        return redirect()->route('product.index')
            ->with('success', 'Product Delete Successfully');
    }
}
