<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ValidatorController extends Controller
{
    public function dashboard(Request $request)
    {
        $users = User::latest()->paginate(12)->withQueryString();

        $results = null;
        if ($request->filled('q')) {
            $q = mb_strtolower($request->q);
            $results = User::where(fn ($query) => $query
                ->whereRaw('lower(name) like ?', ["%{$q}%"])
                ->orWhereRaw('lower(email) like ?', ["%{$q}%"]))
                ->latest()
                ->get();
        }

        return view('validation', ['users' => $users, 'results' => $results]);
    }

    public function updateRole(Request $request, User $user) {
        $validated = $request->validate(['role' => ['required', 'in:pending,member']]);
        abort_unless(in_array($user->role,['pending','member']), 403);
        $user->forceFill(['role' => $validated['role']])->save();
        return back()->with('status', 'Rôle mis à jour :)');
    }
}
