<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PlaylistController extends Controller
{
    public function index()
    {
        $episodes = Product::with('collection')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Product $product) => [
                'id' => (string) $product->id,
                'title' => $product->name,
                'url' => route('episodes.show', $product),
                'cover' => asset($product->cover_image ?: 'images/podcast/hero-studio.jpg'),
                'collection' => $product->collection->name,
                'duration' => $product->size,
                'audioUrl' => $product->audio_source_url,
            ])
            ->values();

        return view('products.playlists', compact('episodes'));
    }
}
