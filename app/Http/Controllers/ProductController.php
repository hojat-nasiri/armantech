<?php

namespace App\Http\Controllers;

use App\Support\ProductCatalog;
use App\Support\ProductDetail;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function __invoke(string $category, string $product): View
    {
        $categoryDetails = ProductCatalog::category($category);
        $details = ProductDetail::find($category, $product);
        abort_if($categoryDetails === null || $details === null, 404);

        return view('pages.product', [
            'category' => $categoryDetails,
            'product' => $details,
        ]);
    }
}
