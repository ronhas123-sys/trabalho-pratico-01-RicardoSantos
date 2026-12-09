<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $collections = Collection::withCount('products')
            ->with(['products' => fn ($query) => $query
                ->select('id', 'collection_id', 'cover_image')
                ->orderBy('id')])
            ->get();
        $spotlightProduct = Product::with('collection')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();
        $releaseQuery = Product::with('collection');

        if ($spotlightProduct) {
            $releaseQuery->where('id', '!=', $spotlightProduct->id);
        }

        $releaseProducts = $releaseQuery
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();
        $excludedIds = $releaseProducts->modelKeys();

        if ($spotlightProduct) {
            $excludedIds[] = $spotlightProduct->id;
        }

        $featuredProducts = Product::with('collection')
            ->whereNotIn('id', $excludedIds)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();
        $episodesCount = Product::count();
        $totalMinutes = Product::all()->sum(fn (Product $product) => (int) $product->size);

        return view('home', compact('collections', 'spotlightProduct', 'releaseProducts', 'featuredProducts', 'episodesCount', 'totalMinutes'));
    }

    public function about()
    {
        $collectionsCount = Collection::count();
        $productsCount = Product::count();

        return view('about', compact('collectionsCount', 'productsCount'));
    }
}
