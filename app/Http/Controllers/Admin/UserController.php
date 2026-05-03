<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->search, fn($q,$s) =>
                       $q->where('name','LIKE',"%$s%")
                         ->orWhere('email','LIKE',"%$s%"))
                     ->when($request->role, fn($q,$r) => $q->where('role',$r))
                     ->latest()->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:admin,doctor,patient']);

        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot change your own role.');
        }

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role updated to ' . $request->role . '!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account.');
        }

        $user->delete();
        return back()->with('success', 'User removed.');
    }
}