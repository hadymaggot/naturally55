<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;

class SeoController extends Controller
{
    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /logout',
            'Disallow: /*?q=',
            '',
            'Sitemap: '.route('shop.sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap()
    {
        $pages = collect([
            ['loc' => route('shop.home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('shop.products.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('shop.reviews.index'), 'priority' => '0.5', 'changefreq' => 'weekly'],
            ['loc' => route('shop.contact'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ]);

        $products = Product::orderBy('id')->get(['id', 'updated_at'])->map(fn (Product $product) => [
            'loc' => route('shop.products.show', $product),
            'lastmod' => $product->updated_at?->toAtomString(),
            'priority' => '0.8',
            'changefreq' => 'weekly',
        ]);

        return response()
            ->view('shop.sitemap', ['urls' => $pages->concat($products)])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
