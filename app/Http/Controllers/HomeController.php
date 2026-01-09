<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Services\ProductApiService;
use Illuminate\Support\Str;

class HomeController extends Controller
{

    protected $productService;

    public function __construct(ProductApiService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        $productsArray = $this->productService->getAllProducts();

        // Manual Pagination Logic
        $page = $request->get('page', 1);
        $perPage = 8;
        $offset = ($page - 1) * $perPage;

        // Convert to collection for easier slicing if needed, or just array_slice
        $itemsForCurrentPage = array_slice($productsArray, $offset, $perPage);

        $products = new \Illuminate\Pagination\LengthAwarePaginator(
            $itemsForCurrentPage,
            count($productsArray),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('welcome', compact('products'));
    }
}
