<?php

namespace App\Services;


use App\Contracts\ProductContract;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductServices implements ProductContract
{

    public const int PAGE = 10;

    public function filter(ProductRequest $request): LengthAwarePaginator
    {
        $query = Product::query();

        if ($request->has('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->has('in_stock')) {
            $query->where('in_stock', $request->in_stock);
        }

        if ($request->has('price_from')) {
            $query->where('price', '>=', $request->price_from);
        }

        if ($request->has('price_to')) {
            $query->where('price', '<=', $request->price_to);
        }

        if ($request->has('rating_from')) {
            $query->where('rating', '>=', $request->rating_from);
        }

        if ($request->has('sort') && $request->has('direction')) {
            $query->orderBy($request->sort, $request->direction);
        }

        return $query->paginate(self::PAGE);
    }
}
