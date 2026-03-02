<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use  Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller implements HasMiddleware

{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view users', only: (['index'])),
            new Middleware('permission:create users', only: (['create'])),
            new Middleware('permission:edit users', only: (['edit'])),
            new Middleware('permission:delete users', only: (['destroy'])),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::oldest()->paginate(10);
        return view('users.list', [
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::orderBy('name', 'asc')->get();
        return view('users.create', [
            'roles' => $roles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $vaildator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);
        if ($vaildator->fails()) {
            return redirect()->route('users.create')->withInput()->withErrors($vaildator);
        }

        $users = new User();
        $users->name = $request->name;
        $users->email = $request->email;
        $users->password = Hash::make($request->password);
        $users->save();

        $users->syncRoles($request->roles);
        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = User::findOrFail($id);
        $roles = Role::orderBy('name', 'asc')->get();
        $hasRoles = $users->roles->pluck('id');

        return view('users.edit', [
            'user' => $users,
            'roles' => $roles,
            'hasRoles' => $hasRoles
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $users = User::findOrFail($id);
        $vaildator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
        ]);
        if ($vaildator->fails()) {
            return redirect()->route('users.edit', $id)->withInput()->withErrors($vaildator);
        }

        $users->name = $request->name;
        $users->email = $request->email;
        $users->save();

        $users->syncRoles($request->roles);
        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
         $users = User:: find($request->id);
        if ($users == null) {
            session()->flash('error', 'User not found');
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ]);
        }
        $users->delete();
        session()->flash('success', 'User deleted successfully');
        return response()->json([
            'status' => 'success',
            'message' => 'User deleted successfully'
        ]);
    }
}
