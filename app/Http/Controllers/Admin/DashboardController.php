<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EquipmentItem;
use App\Models\RentalRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_equipment' => EquipmentItem::count(),
            'published_equipment' => EquipmentItem::where('status', 'published')->count(),
            'active_rentals' => RentalRequest::where('status', 'active')->where('request_type', 'rental')->count(),
            'active_purchases' => RentalRequest::where('status', 'active')->where('request_type', 'purchase')->count(),
            'installations_count' => RentalRequest::where('status', 'active')->where('needs_installation', true)->count(),
            'users_count' => User::where('role', 'user')->count(),
        ];

        $equipmentItems = EquipmentItem::query()
            ->with('category')
            ->withCount(['activeRequests', 'activePurchaseRequests'])
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact('stats', 'equipmentItems'));
    }

    public function requests(Request $request): View
    {
        $query = RentalRequest::query()
            ->with(['user', 'equipmentItem.category'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('type')) {
            $query->where('request_type', $request->input('type'));
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('admin.requests.index', compact('requests'));
    }
}