<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles');
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
        }
        if ($request->role) {
            $query->role($request->role);
        }
        $users = $query->latest()->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,manager,employee',
        ]);

        $user->update($request->only('name', 'email'));
        $user->syncRoles([$request->role]);

        activity()->causedBy(auth()->user())
            ->performedOn($user)
            ->log("Updated user role to {$request->role}");

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot delete yourself.');
        $user->delete();

        activity()->causedBy(auth()->user())
            ->performedOn($user)
            ->log('Deleted user');

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted.');
    }

    public function toggleActive(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot deactivate yourself.');

        $user->update(['is_active' => ! $user->is_active]);

        activity()->causedBy(auth()->user())
            ->performedOn($user)
            ->log($user->is_active ? 'Activated user' : 'Deactivated user');

        return redirect()->route('admin.users.index')
            ->with('success', 'User status updated.');
    }
}
