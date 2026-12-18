<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ValidatesDonors;
use App\Http\Controllers\Controller;
use App\Models\Donor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorController extends Controller
{
    use ValidatesDonors;

    /**
     * Admin melihat dan mengelola seluruh data pendonor.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'blood_type', 'rhesus', 'availability']);

        $donors = Donor::query()
            ->with('user')
            ->when(filled($filters['q'] ?? null), function ($query) use ($filters) {
                $search = trim((string) $filters['q']);

                $query->where(function ($query) use ($search) {
                    $query->where('city', 'like', '%'.$search.'%')
                        ->orWhereHas('user', fn ($query) => $query->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when(filled($filters['blood_type'] ?? null), fn ($query) => $query->where('blood_type', $filters['blood_type']))
            ->when(filled($filters['rhesus'] ?? null), fn ($query) => $query->where('rhesus', $filters['rhesus']))
            ->when(filled($filters['availability'] ?? null), fn ($query) => $query->where('availability', $filters['availability']))
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total_donors' => Donor::query()->count(),
            'available_donors' => Donor::query()
                ->where('availability', Donor::AVAILABILITY_AVAILABLE)
                ->count(),
            'unavailable_donors' => Donor::query()
                ->where('availability', Donor::AVAILABILITY_UNAVAILABLE)
                ->count(),
        ];

        return view('admin.donors.index', compact('donors', 'filters', 'stats'));
    }

    /**
     * Form edit data pendonor oleh admin.
     */
    public function edit(Donor $donor): View
    {
        $donor->load('user');

        return view('admin.donors.edit', compact('donor'));
    }

    /**
     * Perbarui data pendonor oleh admin.
     */
    public function update(Request $request, Donor $donor): RedirectResponse
    {
        $data = $this->validateDonor($request);
        $donor->update($data);

        return redirect()
            ->route('admin.donors.index')
            ->with('success', 'Data pendonor berhasil diperbarui.');
    }

    /**
     * Hapus data pendonor oleh admin.
     */
    public function destroy(Donor $donor): RedirectResponse
    {
        $donor->delete();

        return redirect()
            ->route('admin.donors.index')
            ->with('success', 'Data pendonor berhasil dihapus.');
    }
}
