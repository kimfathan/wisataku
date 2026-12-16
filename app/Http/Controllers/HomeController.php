<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $categoryOrder = array_flip(['alam', 'pantai', 'budaya', 'kuliner']);
        $categories = Category::orderBy('name')->get()
            ->sortBy(fn (Category $category): int => $categoryOrder[$category->slug] ?? PHP_INT_MAX);
        $selectedCategory = $categories->firstWhere('slug', '===', $request->query('kategori'))?->slug;

        $destinations = Destination::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->inCategories($selectedCategory === null ? [] : [$selectedCategory])
            ->orderByDesc('reviews_count')
            ->orderBy('name')
            ->take(6)
            ->get();

        return view('home', compact('categories', 'destinations', 'selectedCategory'));
    }
}
