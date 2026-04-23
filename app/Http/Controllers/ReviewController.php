<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        $validated['user_id'] = auth()->id();
        $validated['product_id'] = $product->id;

        Review::create($validated);

        return back()->with('success', 'Votre évaluation a été ajoutée !');
    }
}
