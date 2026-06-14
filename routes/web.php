<?php

use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Models\Product;

Route::get('/', function () {
    $categories = Category::with(['products' => function($q) {
        $q->where('is_active', true)->with(['variants' => function($vq) {
            $vq->where('is_active', true);
        }]);
    }])->get();
    
    return view('welcome', compact('categories'));
});
