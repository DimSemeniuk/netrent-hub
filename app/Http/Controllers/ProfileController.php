<?php

namespace App\Http\Controllers;

use App\Models\RentalRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeRequests = RentalRequest::query()
            ->with(['equipmentItem.category'])
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->latest()
            ->get();

        $cancelledRequests = RentalRequest::query()
            ->with(['equipmentItem.category'])
            ->where('user_id', $user->id)
            ->where('status', 'cancelled')
            ->latest()
            ->get();

        return view('profile.index', compact('user', 'activeRequests', 'cancelledRequests'));
    }
}