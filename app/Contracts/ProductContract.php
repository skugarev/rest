<?php

namespace App\Contracts;

use App\Http\Requests\ProductRequest;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductContract
{

    public function filter(ProductRequest $request): LengthAwarePaginator;
}
