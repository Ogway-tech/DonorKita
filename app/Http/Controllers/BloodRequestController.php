<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesBloodRequests;
use App\Models\BloodRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BloodRequestController extends Controller
{
    use ValidatesBloodRequests;

    /**
     * Daftar seluruh permintaan darah dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $filters = $request->only([
            'q',
            'blood_type',
            'rhesus',
            'hospital',
            'status',
            'urgency',
            'sort',
        ]);

        $requests = BloodRequest::query()
            ->with('user')
            ->filter($filters)
            ->paginate(10)
            ->withQueryString();

        $hospitals = BloodRequest::hospitalNames();

        return view('blood-requests.index', compact('requests', 'filters', 'hospitals'));
    }

    /**
     * Form tambah permintaan darah.
     */
    public function create(): View
    {
        return view('blood-requests.create');
    }

    /**
     * Simpan permintaan baru milik pengguna yang sedang login.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBloodRequest($request);

        // user_id dan status awal tidak pernah diambil dari input form.
        $bloodRequest = new BloodRequest($data);
        $bloodRequest->user_id = $request->user()->id;
        $bloodRequest->status = BloodRequest::STATUS_NEEDED;
        $bloodRequest->save();

        return redirect()
            ->route('blood-requests.show', $bloodRequest)
            ->with('success', 'Permintaan darah berhasil ditambahkan.');
    }

    /**
     * Detail permintaan (hanya untuk pengguna yang sudah login).
     */
    public function show(BloodRequest $bloodRequest): View
    {
        $this->authorize('view', $bloodRequest);

        $bloodRequest->load('user');

        return view('blood-requests.show', compact('bloodRequest'));
    }

    /**
     * Form edit permintaan (hanya pemilik atau admin).
     */
    public function edit(BloodRequest $bloodRequest): View
    {
        $this->authorize('update', $bloodRequest);

        return view('blood-requests.edit', compact('bloodRequest'));
    }

    /**
     * Simpan perubahan permintaan (hanya pemilik atau admin).
     */
    public function update(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        $this->authorize('update', $bloodRequest);

        $data = $this->validateBloodRequest($request, true);
        $bloodRequest->update($data);

        return redirect()
            ->route('blood-requests.show', $bloodRequest)
            ->with('success', 'Permintaan darah berhasil diperbarui.');
    }

    /**
     * Hapus permintaan (hanya pemilik atau admin).
     */
    public function destroy(BloodRequest $bloodRequest): RedirectResponse
    {
        $this->authorize('delete', $bloodRequest);

        $bloodRequest->delete();

        return redirect()
            ->route('blood-requests.index')
            ->with('success', 'Permintaan darah berhasil dihapus.');
    }

    /**
     * Halaman "Permintaan Saya": hanya permintaan milik pengguna yang login.
     */
    public function myRequests(Request $request): View
    {
        $requests = $request->user()
            ->bloodRequests()
            ->latest()
            ->latest('id')
            ->paginate(10);

        return view('blood-requests.my-requests', compact('requests'));
    }

    /**
     * Ubah status permintaan milik sendiri (atau oleh admin).
     */
    public function updateStatus(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        $this->authorize('update', $bloodRequest);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(BloodRequest::STATUSES)],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status permintaan tidak valid.',
        ]);

        $bloodRequest->update(['status' => $validated['status']]);

        $message = $validated['status'] === BloodRequest::STATUS_FULFILLED
            ? 'Status permintaan berhasil diubah menjadi Terpenuhi.'
            : 'Status permintaan berhasil diubah menjadi Dibutuhkan.';

        return back()->with('success', $message);
    }
}
