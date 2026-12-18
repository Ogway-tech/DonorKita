<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard pengguna dengan statistik langsung dari database.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'active_requests' => BloodRequest::active()->count(),
            'fulfilled_requests' => BloodRequest::fulfilled()->count(),
            'my_requests' => $user->bloodRequests()->count(),
            'my_active_requests' => $user->bloodRequests()->active()->count(),
            'my_fulfilled_requests' => $user->bloodRequests()->fulfilled()->count(),
            'my_expired_requests' => $user->bloodRequests()->expired()->count(),
            'urgent_requests' => BloodRequest::active()
                ->where('urgency', BloodRequest::URGENCY_URGENT)
                ->count(),
        ];

        $urgentRequests = BloodRequest::active()
            ->where('urgency', BloodRequest::URGENCY_URGENT)
            ->with('user')
            ->orderBy('deadline')
            ->take(3)
            ->get();

        $latestRequests = BloodRequest::active()
            ->with('user')
            ->latest()
            ->latest('id')
            ->take(3)
            ->get();

        $myRecentRequests = $user->bloodRequests()
            ->latest()
            ->latest('id')
            ->take(4)
            ->get();

        return view('dashboard.index', compact('stats', 'urgentRequests', 'latestRequests', 'myRecentRequests'));
    }
}
