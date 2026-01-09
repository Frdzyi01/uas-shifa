<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $roducts = product::all();
        return view('welcome', compact('products'));
    }
}
