<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\ReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    private const SORTS = [
        'terbaru' => 'Terbaru',
        'tertinggi' => 'Rating tertinggi',
        'terendah' => 'Rating terendah',
    ];

    public function index(Request $request)
    {
        if ($request->filled('produk') && $product = Product::find($request->query('produk'))) {
            return redirect()->route('shop.products.reviews', $product);
        }

        return $this->listing($request, null);
    }

    public function product(Request $request, Product $product)
    {
        return $this->listing($request, $product);
    }

    public function store(ReviewRequest $request, Product $product)
    {
        $product->reviews()->create($request->validated());

        return redirect()->to(route('shop.products.show', $product).'#ulasan')
            ->with('success', 'Terima kasih, ulasan Anda sudah tersimpan.');
    }

    private function listing(Request $request, ?Product $produk)
    {
        $base = fn () => Review::query()->when($produk, fn ($query) => $query->where('product_id', $produk->id));

        $jumlah = $base()->count();
        $rataRata = $jumlah ? round((float) $base()->avg('rating'), 1) : null;
        $perRating = $base()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $distribusi = collect(range(5, 1))->mapWithKeys(fn ($bintang) => [$bintang => (int) ($perRating[$bintang] ?? 0)]);

        $bintang = in_array((int) $request->query('bintang'), [1, 2, 3, 4, 5], true) ? (int) $request->query('bintang') : null;
        $urut = array_key_exists($request->query('urut'), self::SORTS) ? $request->query('urut') : 'terbaru';

        $reviews = $base()
            ->with('product')
            ->when($bintang, fn ($query) => $query->where('rating', $bintang))
            ->when($urut === 'tertinggi', fn ($query) => $query->orderByDesc('rating')->latest())
            ->when($urut === 'terendah', fn ($query) => $query->orderBy('rating')->latest())
            ->when($urut === 'terbaru', fn ($query) => $query->latest())
            ->paginate($this->perPage($request, 5))
            ->withQueryString();

        $sorts = self::SORTS;

        return view('shop.reviews.index', compact('reviews', 'jumlah', 'rataRata', 'distribusi', 'produk', 'bintang', 'urut', 'sorts'));
    }
}
