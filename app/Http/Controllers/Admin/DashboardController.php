<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard administrator dengan statistik keseluruhan aplikasi.
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::query()->count(),
            'total_requests' => BloodRequest::query()->count(),
            'active_requests' => BloodRequest::active()->count(),
            'fulfilled_requests' => BloodRequest::fulfilled()->count(),
            'expired_requests' => BloodRequest::expired()->count(),
            'urgent_requests' => BloodRequest::active()
                ->where('urgency', BloodRequest::URGENCY_URGENT)
                ->count(),
            'total_donors' => Donor::query()->count(),
            'available_donors' => Donor::query()
                ->where('availability', Donor::AVAILABILITY_AVAILABLE)
                ->count(),
        ];

        $latestRequests = BloodRequest::query()
            ->with('user')
            ->latest()
            ->latest('id')
            ->take(5)
            ->get();

        $urgentRequests = BloodRequest::active()
            ->where('urgency', BloodRequest::URGENCY_URGENT)
            ->with('user')
            ->orderBy('deadline')
            ->take(5)
            ->get();

        $latestUsers = User::query()
            ->withCount('bloodRequests')
            ->latest()
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestRequests', 'urgentRequests', 'latestUsers'));
    }
}
