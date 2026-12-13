<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EquipmentItem;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredItems = EquipmentItem::query()
            ->with('category')
            ->withCount('activeRequests')
            ->where('status', 'published')
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->take(6)
            ->get();

        $categories = Category::withCount([
            'equipmentItems as published_count' => fn ($q) => $q->where('status', 'published'),
        ])->get();

        return view('home', compact('featuredItems', 'categories'));
    }
}