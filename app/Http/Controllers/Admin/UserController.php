<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Daftar seluruh pengguna terdaftar.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $users = User::query()
            ->with('donor')
            ->withCount('bloodRequests')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total_users' => User::query()->count(),
            'admins' => User::query()->where('role', User::ROLE_ADMIN)->count(),
            'regular_users' => User::query()->where('role', User::ROLE_USER)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats', 'search'));
    }

    /**
     * Hapus akun pengguna biasa. Akun admin dan akun sendiri tidak dapat dihapus.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isAdmin()) {
            return back()->with('error', 'Akun administrator tidak dapat dihapus melalui halaman ini.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun '.$name.' berhasil dihapus.');
    }
}
