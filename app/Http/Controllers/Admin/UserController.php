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
        $query = User::query()->withCount('reports');

        if ($term = $request->string('q')->toString()) {
            $query->where(function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        return view('admin.users', [
            'users' => $query->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function toggleAdmin(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', __('admin.cannot_moderate_self'));
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        return back()->with('success', __('admin.role_updated'));
    }

    public function ban(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', __('admin.cannot_moderate_self'));
        }

        $user->update(['banned_at' => now()]);

        return back()->with('success', __('admin.user_banned'));
    }

    public function unban(Request $request, User $user): RedirectResponse
    {
        $user->update(['banned_at' => null]);

        return back()->with('success', __('admin.user_unbanned'));
    }
}
