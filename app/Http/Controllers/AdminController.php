<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    protected $productService;

    public function __construct(\App\Services\ProductApiService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $orders = $this->productService->getOrders();
        // $orders is array of objects. View should handle it.
        return view('admin.orders.index', compact('orders'));
    }
}
