<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        // Поиск по названию
        if ($search = $request->input('search')) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Фильтр по категории
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Фильтр по цене
        if ($priceMin = $request->input('price_min')) {
            $query->where('price', '>=', $priceMin);
        }
        if ($priceMax = $request->input('price_max')) {
            $query->where('price', '<=', $priceMax);
        }

        // Сортировка
        $sort = $request->input('sort', 'name_asc');
        match ($sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_desc'  => $query->orderByDesc('name'),
            default      => $query->orderBy('name'),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }
}
