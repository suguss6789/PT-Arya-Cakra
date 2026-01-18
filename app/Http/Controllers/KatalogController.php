<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Tampilkan semua kategori beserta produk
     */
    public function index()
    {
        $categories = Category::with('products')->get();

        return view('katalog.index', compact('categories'));
    }

    /**
     * Tampilkan produk berdasarkan kategori (slug)
     */
    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->with('products')
            ->firstOrFail();

        return view('katalog.category', compact('category'));
    }

    /**
     * Tampilkan detail produk
     */
    public function show(int $id)
    {
        $product = \App\Models\Product::with('category')->findOrFail($id);

        return view('katalog.show', compact('product'));
    }
}