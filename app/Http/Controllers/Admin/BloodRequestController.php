<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ValidatesBloodRequests;
use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BloodRequestController extends Controller
{
    use ValidatesBloodRequests;

    /**
     * Admin dapat melihat seluruh permintaan darah dari semua pengguna.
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

        return view('admin.requests.index', compact('requests', 'filters', 'hospitals'));
    }

    /**
     * Form tambah permintaan oleh admin.
     */
    public function create(): View
    {
        return view('admin.requests.create');
    }

    /**
     * Simpan permintaan baru; pemilik diambil dari akun admin yang login.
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
            ->route('admin.blood-requests.show', $bloodRequest)
            ->with('success', 'Permintaan darah berhasil ditambahkan.');
    }

    /**
     * Detail permintaan untuk admin.
     */
    public function show(BloodRequest $bloodRequest): View
    {
        $bloodRequest->load('user');

        return view('admin.requests.show', compact('bloodRequest'));
    }

    /**
     * Form edit seluruh permintaan.
     */
    public function edit(BloodRequest $bloodRequest): View
    {
        return view('admin.requests.edit', compact('bloodRequest'));
    }

    /**
     * Admin dapat memperbarui permintaan siapa pun, termasuk statusnya.
     */
    public function update(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        $data = $this->validateBloodRequest($request, true);
        $bloodRequest->update($data);

        return redirect()
            ->route('admin.blood-requests.show', $bloodRequest)
            ->with('success', 'Permintaan darah berhasil diperbarui.');
    }

    /**
     * Admin dapat menghapus permintaan siapa pun.
     */
    public function destroy(BloodRequest $bloodRequest): RedirectResponse
    {
        $bloodRequest->delete();

        return redirect()
            ->route('admin.blood-requests.index')
            ->with('success', 'Permintaan darah berhasil dihapus.');
    }

    /**
     * Ubah status permintaan secara cepat.
     */
    public function updateStatus(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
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
