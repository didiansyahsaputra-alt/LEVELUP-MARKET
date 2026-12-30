<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SecurityLog;
use Illuminate\Http\Request;

class MarketController extends Controller
{
    public function index(Request $r)
    {
        $products = Product::where('is_active', true)
            ->when($r->filled('q'), function ($query) use ($r) {
                $search = $r->input('q');

                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('game', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(9);

        return view('market.index', compact('products'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('market.show', compact('product'));
    }

    public function create()
    {
        return view('market.create');
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'game' => 'required|string|max:80',
            'title' => 'required|string|max:120',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:1000|max:100000000',
            'rank_label' => 'nullable|string|max:80',
            'private_notes' => 'nullable|string|max:2000',
        ]);

        $p = new Product($d);
        $p->user_id = $r->user()->id;
        $p->is_active = true;
        $p->save();

        SecurityLog::create([
            'user_id' => $r->user()->id,
            'event' => 'product_created',
            'ip_address' => $r->ip(),
            'details' => 'Listing #' . $p->id . ' dibuat'
        ]);

        return redirect()
            ->route('products.show', $p)
            ->with('success', 'Listing dibuat.');
    }
}

