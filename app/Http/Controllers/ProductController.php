<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request, bool $savedOnly = false)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'tema' => ['nullable', 'exists:collections,slug'],
            'duracao' => ['nullable', 'in:curta,media,longa'],
            'ordenar' => ['nullable', 'in:recentes,titulo'],
        ]);

        $search = trim($filters['q'] ?? '');
        $selectedTheme = $filters['tema'] ?? '';
        $duration = $filters['duracao'] ?? '';
        $sortOrder = $filters['ordenar'] ?? 'recentes';
        $query = Product::with('collection');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($selectedTheme !== '') {
            $query->whereHas('collection', fn ($query) => $query->where('slug', $selectedTheme));
        }

        if ($sortOrder === 'titulo') {
            $query->orderBy('name');
        } else {
            $query->orderByDesc('published_at')->orderByDesc('id');
        }

        $products = $query->get();

        if ($duration !== '') {
            $products = $products->filter(function (Product $product) use ($duration) {
                $minutes = (int) preg_replace('/[^0-9]/', '', $product->size);

                return match ($duration) {
                    'curta' => $minutes < 40,
                    'media' => $minutes >= 40 && $minutes <= 50,
                    'longa' => $minutes > 50,
                    default => true,
                };
            })->values();
        }

        $collections = Collection::withCount('products')->orderBy('name')->get();

        return view('products.index', compact('products', 'collections', 'search', 'selectedTheme', 'duration', 'sortOrder', 'savedOnly'));
    }

    public function saved(Request $request)
    {
        return $this->index($request, true);
    }

    public function show(Product $product)
    {
        $product->load('collection');
        $relatedProducts = Product::with('collection')
            ->where('collection_id', $product->collection_id)
            ->where('id', '!=', $product->id)
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
