<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->input('status', 'all');
        if (!in_array($status, ['all', 'active', 'trashed'], true)) {
            $status = 'all';
        }

        $query = User::with('gender')->withCount(['reviews', 'ratings']);

        if ($status === 'trashed') {
            $query->onlyTrashed();
        } elseif ($status === 'all') {
            $query->withTrashed();
        }

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('fio', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all' => User::withTrashed()->count(),
            'active' => User::count(),
            'trashed' => User::onlyTrashed()->count(),
        ];

        return view('admin.users.index', compact('users', 'status', 'counts'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()
            ->back(fallback: route('admin.users.index'))
            ->with('success', 'Пользователь удалён');
    }

    public function restore(User $user): RedirectResponse
    {
        if ($user->trashed()) {
            $user->restore();
        }

        return redirect()
            ->back(fallback: route('admin.users.index'))
            ->with('success', 'Пользователь восстановлен');
    }
}