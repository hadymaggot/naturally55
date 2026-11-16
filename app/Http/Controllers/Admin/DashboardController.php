<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;

class DashboardController extends Controller
{
    private const STATUS = [
        'ada' => ['label' => 'Tersedia', 'class' => 'is-success'],
        'hampir_habis' => ['label' => 'Hampir habis', 'class' => 'is-warning'],
        'habis' => ['label' => 'Habis', 'class' => 'is-danger'],
    ];

    public function __invoke()
    {
        $products = Product::with('category')->latest()->get();
        $totalProducts = $products->count();
        $totalCategories = Category::count();
        $totalFeedback = Feedback::count();
        $totalReviews = Review::count();
        $averageRating = $totalReviews ? round((float) Review::avg('rating'), 1) : null;

        $segments = [];
        $offset = 0;
        foreach (self::STATUS as $key => $meta) {
            $count = $products->where('status', $key)->count();
            $percent = $totalProducts ? round($count / $totalProducts * 100, 2) : 0;
            $segments[] = $meta + [
                'count' => $count,
                'dash' => $percent.' '.(100 - $percent),
                'offset' => -$offset,
            ];
            $offset += $percent;
        }

        $perRating = Review::selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $ratingBars = collect(range(5, 1))->map(fn ($star) => [
            'star' => $star,
            'count' => (int) ($perRating[$star] ?? 0),
        ]);

        $categoryBars = Category::withCount('products')
            ->orderByDesc('products_count')
            ->orderBy('kategori')
            ->take(5)
            ->get();

        $latestFeedback = Feedback::latest()->take(12)->get();
        $latestReviews = Review::with('product')->latest()->take(12)->get();
        $latestProducts = $products->take(12);

        $notices = $this->notices($products);

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalFeedback',
            'totalReviews',
            'averageRating',
            'segments',
            'ratingBars',
            'categoryBars',
            'latestFeedback',
            'latestReviews',
            'latestProducts',
            'notices'
        ));
    }

    private function notices($products): array
    {
        $notices = [];

        $shop = collect(Setting::shop())->only(['whatsapp', 'email', 'alamat', 'jam_operasional']);

        if ($shop->contains(fn ($value) => $value === null || $value === '')) {
            $notices[] = [
                'type' => 'warning',
                'icon' => 'bi-shop',
                'text' => 'Info toko belum lengkap',
                'url' => route('admin.settings.edit'),
                'label' => 'Isi',
            ];
        }

        $habis = $products->where('status', 'habis')->count();
        if ($habis) {
            $notices[] = [
                'type' => 'danger',
                'icon' => 'bi-exclamation-octagon-fill',
                'text' => $habis.' produk habis',
                'url' => route('admin.products.index', ['status' => 'habis']),
                'label' => 'Lihat',
            ];
        }

        $tanpaGambar = $products->reject(fn ($product) => $product->hasImage())->count();
        if ($tanpaGambar) {
            $notices[] = [
                'type' => 'warning',
                'icon' => 'bi-image',
                'text' => $tanpaGambar.' produk tanpa foto',
                'url' => route('admin.products.index'),
                'label' => 'Lihat',
            ];
        }

        $tanpaLink = $products->whereNull('tokopedia_url')->count();
        if ($tanpaLink) {
            $notices[] = [
                'type' => 'warning',
                'icon' => 'bi-link-45deg',
                'text' => $tanpaLink.' produk tanpa link Tokopedia',
                'url' => route('admin.products.index'),
                'label' => 'Lihat',
            ];
        }

        $kategoriKosong = Category::doesntHave('products')->count();
        if ($kategoriKosong) {
            $notices[] = [
                'type' => 'warning',
                'icon' => 'bi-tags',
                'text' => $kategoriKosong.' kategori kosong',
                'url' => route('admin.categories.index'),
                'label' => 'Lihat',
            ];
        }

        return $notices;
    }
}
