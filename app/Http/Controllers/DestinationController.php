<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    // Halaman Daftar Destinasi: pencarian, filter kategori, urutkan
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $selected = array_values(array_filter((array) $request->input('kategori', []), 'is_string'));

        $destinations = Destination::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->search($request->input('q'))
            ->inCategories($selected)
            ->urutkan($request->input('urut'))
            ->paginate(9)
            ->withQueryString();

        return view('destinations.index', compact('categories', 'destinations', 'selected'));
    }

    // Halaman Peta Destinasi
    public function map(Request $request): View
    {
        $destinations = Destination::with('category')
            ->withAvg('reviews', 'rating')
            ->search($request->input('q'))
            ->orderBy('name')
            ->get();

        $markers = $destinations->map(fn (Destination $d) => [
            'name' => $d->name,
            'category' => $d->category->name,
            'rating' => $d->rating_text,
            'lat' => $d->latitude,
            'lng' => $d->longitude,
            'url' => route('destinations.show', $d),
        ])->values();

        return view('destinations.map', compact('destinations', 'markers'));
    }

    // Halaman Detail Destinasi
    public function show(Request $request, Destination $destination): View
    {
        $destination->load('category')->loadAvg('reviews', 'rating')->loadCount('reviews');

        $reviews = $destination->reviews()->with('user')->latest()->paginate(5);

        $myReview = $request->user()
            ? $destination->reviews()->where('user_id', $request->user()->id)->first()
            : null;

        return view('destinations.show', compact('destination', 'reviews', 'myReview'));
    }
}
