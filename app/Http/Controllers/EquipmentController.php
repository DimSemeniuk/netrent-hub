<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EquipmentItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = EquipmentItem::query()
            ->with('category')
            ->withCount('activeRequests')
            ->where('status', 'published');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('starts_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('starts_at', '<=', $request->input('date_to'));
        }

        $items = $query
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('equipment.index', compact('items', 'categories'));
    }

    public function show(EquipmentItem $equipmentItem): View
    {
        if ($equipmentItem->status !== 'published' && (!auth()->check() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        $equipmentItem->load(['category', 'creator'])->loadCount('activeRequests');

        $userRequest = null;
        if (auth()->check()) {
            $userRequest = $equipmentItem->rentalRequests()
                ->where('user_id', auth()->id())
                ->first();
        }

        return view('equipment.show', compact('equipmentItem', 'userRequest'));
    }
}