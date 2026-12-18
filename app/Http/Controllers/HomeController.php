<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Donor;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman beranda publik. Tidak menampilkan kontak atau data sensitif.
     */
    public function index(): View
    {
        $stats = [
            'active_requests' => BloodRequest::active()->count(),
            'fulfilled_requests' => BloodRequest::fulfilled()->count(),
            'available_donors' => Donor::query()
                ->where('availability', Donor::AVAILABILITY_AVAILABLE)
                ->count(),
            'total_requests' => BloodRequest::query()->count(),
        ];

        $urgentCount = BloodRequest::active()
            ->where('urgency', BloodRequest::URGENCY_URGENT)
            ->count();

        // Ringkasan publik: relasi user dan kolom kontak tidak diambil/ditampilkan.
        $recentRequests = BloodRequest::active()
            ->latest()
            ->latest('id')
            ->take(4)
            ->get();

        return view('home', compact('stats', 'urgentCount', 'recentRequests'));
    }
}
