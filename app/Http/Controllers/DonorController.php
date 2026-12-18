<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesDonors;
use App\Models\Donor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorController extends Controller
{
    use ValidatesDonors;

    /**
     * Daftar pendonor yang dapat diakses setelah login.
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
            ->orderByRaw("CASE WHEN availability = 'available' THEN 0 ELSE 1 END")
            ->latest()
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $myDonor = $request->user()->donor;

        return view('donors.index', compact('donors', 'myDonor', 'filters'));
    }

    /**
     * Form pendaftaran profil pendonor (maksimal satu per akun).
     */
    public function create(): View
    {
        $this->authorize('create', Donor::class);

        return view('donors.create');
    }

    /**
     * Simpan profil pendonor milik pengguna yang login.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Donor::class);

        $data = $this->validateDonor($request);

        // user_id selalu diambil dari sesi login, tidak pernah dari input form.
        $donor = new Donor($data);
        $donor->user_id = $request->user()->id;
        $donor->save();

        return redirect()
            ->route('donors.index')
            ->with('success', 'Profil pendonor berhasil didaftarkan. Terima kasih telah bergabung!');
    }

    /**
     * Form edit profil pendonor (pemilik atau admin).
     */
    public function edit(Donor $donor): View
    {
        $this->authorize('update', $donor);

        return view('donors.edit', compact('donor'));
    }

    /**
     * Perbarui profil pendonor (pemilik atau admin).
     */
    public function update(Request $request, Donor $donor): RedirectResponse
    {
        $this->authorize('update', $donor);

        $data = $this->validateDonor($request);
        $donor->update($data);

        return redirect()
            ->route('donors.index')
            ->with('success', 'Profil pendonor berhasil diperbarui.');
    }

    /**
     * Hapus profil pendonor (pemilik atau admin).
     */
    public function destroy(Donor $donor): RedirectResponse
    {
        $this->authorize('delete', $donor);

        $donor->delete();

        return redirect()
            ->route('donors.index')
            ->with('success', 'Profil pendonor berhasil dihapus.');
    }
}
