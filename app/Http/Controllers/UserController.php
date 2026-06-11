<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\User;


class UserController extends BaseController
{

   public function changeRole(Request $request, string $userId)
   {
    $request->validate([
        'role' => 'required|exists:roles,name',
    ]);

    $user = User::findOrFail($userId);

    $user->syncRoles($request->input('role'));

    return redirect()->back()->with('success', 'User role updated successfully.');
   }

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view-users')->only('index', 'show');
        $this->middleware('permission:create-users')->only('create', 'store');
        $this->middleware('permission:edit-users')->only('edit', 'update');
        $this->middleware('permission:delete-users')->only('destroy');
    }

    public function index()
    {
        $users = User::all();

        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a new user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
          
            'name' => 'required|string|max:25',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,staff,user'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        $user->syncRoles($validated['role']);

        return redirect()->back()
            ->with('success', 'User created Successfully');
    }

    /**
     * Show specific user
     */
    public function show(string $user)
    {
        $user = User::with([
            'tickets',
            'replies'
        ])->findOrFail($user);
        return view('users.show', compact('user'));
    }

    /**
     * Update User
     */
    public function edit(string $user)
    {
        $user = User::findOrFail($user);
        return view('user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $user)
    {
        $user = User::findOrFail($user);

        $validated = $request->validate([
            'name' => 'required|string|max:25',
            'email' => 'required|email',
            'role' => 'required|in:admin,staff,user'
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $user->syncRoles($validated['role']);

        return redirect()->back()
            ->with('Success', 'user updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $user)
    {
        $user = User::findOrFail($user);

        $user->delete();

        return redirect()->back()
            ->with('Success', 'user deleted successfully');
        
    }
}
