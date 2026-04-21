<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Contracts\ProductContract;

class ProductController extends Controller
{
    public function index(ProductRequest $request, ProductContract $productServices)
    {
        return ProductResource::collection($productServices->filter($request));
    }
}
