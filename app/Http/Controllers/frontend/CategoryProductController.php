<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
class CategoryProductController extends Controller
{
    //
     public function category(Request $request, Category $category)
    {
        $baseQuery = $category->products()->where('status', 1);

        $minAvailablePrice = (float) ($baseQuery->min('sale_price') ?? 0);
        $maxAvailablePrice = (float) ($baseQuery->max('sale_price') ?? 0);

        if ($maxAvailablePrice <= 0) {
            $maxAvailablePrice = 1000000;
        }

        $selectedMinPrice = (float) $request->query('min_price', $minAvailablePrice);
        $selectedMaxPrice = (float) $request->query('max_price', $maxAvailablePrice);

        // Clamp query values into the available range to avoid invalid filters.
        $selectedMinPrice = max($minAvailablePrice, min($selectedMinPrice, $maxAvailablePrice));
        $selectedMaxPrice = max($minAvailablePrice, min($selectedMaxPrice, $maxAvailablePrice));

        if ($selectedMinPrice > $selectedMaxPrice) {
            [$selectedMinPrice, $selectedMaxPrice] = [$selectedMaxPrice, $selectedMinPrice];
        }

        $products = $category->products()
            ->where('status', 1)
            ->whereBetween('sale_price', [$selectedMinPrice, $selectedMaxPrice])
            ->paginate(9)
            ->appends($request->query());

        $categories = Category::where('status', 1)->get();  // 1 collection
        $new_products = $category->products()->where('status', 1)->orderBy('created_at', 'DESC')->take(3)->get();
        $banner_static = Banner::where('type', 'static')->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->first();
        return view('frontend.category', compact(
            'category',
            'products',
            'categories',
            'new_products',
            'minAvailablePrice',
            'maxAvailablePrice',
            'selectedMinPrice',
            'selectedMaxPrice',
            'banner_static'
        ));
    }
    
    
    
    
     public function product(Product $product)
    {
        $products = Product::where('category_id', $product->category_id)->limit(12)->get();
        $banner_static = Banner::where('type', 'static')->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->first();
        return view('frontend.product', compact('product', 'products', 'banner_static'));
    }

}
