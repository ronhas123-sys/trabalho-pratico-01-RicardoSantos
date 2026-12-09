<?php

namespace App\Http\Controllers;

use App\Models\Collection;

class CollectionController extends Controller
{
    public function show(Collection $collection)
    {
        $collection->load('products');
        $collections = Collection::orderBy('name')->get();

        return view('collections.show', compact('collection', 'collections'));
    }
}
