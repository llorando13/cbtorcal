<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index()
    {
        $products = Product::with(['sizes' => function ($query) {
            $query->wherePivot('available', true)->orderBy('id');
        }])->where('available', true)->get();

        return view('store.index', compact('products'));
    }

}

