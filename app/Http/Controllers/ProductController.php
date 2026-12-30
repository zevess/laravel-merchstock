<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Services\Interfaces\ProductServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private ProductServiceInterface $productService
    ) {}

    public function index(Request $request): View
    {
        $products = $this->productService->getPaginated(
            $request->only(['q', 'id', 'sort', 'order']),
            4,
        );
        return view('products.index', compact('products'));
    }

    public function show(string $slug, int $id): View
    {
        $product = $this->productService->getBySlugAndId($slug, $id);
        return view('products.show', compact('product'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->productService->create($request->validated());
        return redirect()->route('products.index')->with('success', 'Товар успешно создан');
    }
}
