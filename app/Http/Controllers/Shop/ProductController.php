<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private const SORTS = [
        'terbaru' => 'Terbaru',
        'termurah' => 'Harga terendah',
        'termahal' => 'Harga tertinggi',
        'nama' => 'Nama A-Z',
        'rating' => 'Rating tertinggi',
    ];

    public function index(Request $request)
    {
        $min = is_numeric($request->query('harga_min')) ? max(0, (float) $request->query('harga_min')) : null;
        $max = is_numeric($request->query('harga_max')) ? max(0, (float) $request->query('harga_max')) : null;

        $products = Product::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->search($request->query('q'))
            ->when($request->filled('kategori'), fn ($query) => $query->where('kategori_id', (int) $request->query('kategori')))
            ->available($request->boolean('tersedia'))
            ->priceRange($min, $max)
            ->sortBy($request->query('urut'))
            ->paginate($this->perPage($request, 12))
            ->withQueryString();

        $categories = Category::withCount('products')->orderBy('kategori')->get();
        $totalProduk = Product::count();
        $sorts = self::SORTS;
        $nomorWhatsapp = Setting::shop()['whatsapp'];

        $suggestions = $products->total() && ! $products->hasPages()
            ? Product::with('category')
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->whereNotIn('id', $products->pluck('id'))
                ->available($request->boolean('tersedia'))
                ->priceRange($min, $max)
                ->latest()
                ->take(14)
                ->get()
            : collect();

        return view('shop.products.index', compact('products', 'categories', 'totalProduk', 'sorts', 'nomorWhatsapp', 'suggestions'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        $reviewCount = $product->reviews()->count();
        $reviews = $product->reviews()->latest()->take(8)->get();
        $averageRating = $reviewCount ? round((float) $product->reviews()->avg('rating'), 1) : null;
        $perRating = $product->reviews()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $distribution = collect(range(5, 1))->mapWithKeys(fn ($star) => [$star => (int) ($perRating[$star] ?? 0)]);
        $nomorWhatsapp = Setting::shop()['whatsapp'];

        $related = Product::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->whereKeyNot($product->id)
            ->orderByRaw('kategori_id = ? desc', [$product->kategori_id])
            ->latest()
            ->take(8)
            ->get();

        return view('shop.products.show', compact('product', 'reviews', 'reviewCount', 'averageRating', 'distribution', 'nomorWhatsapp', 'related'));
    }
}
