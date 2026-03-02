<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use  Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RoleController extends Controller implements HasMiddleware
{
     public static function middleware():array
    {
        return [
            new Middleware('permission:view roles', only:(['index'])),
            new Middleware('permission:create roles', only:(['create'])),
            new Middleware('permission:edit roles', only:(['edit'])),
            new Middleware('permission:delete roles', only:(['destroy'])),
        ];
    }

    // this method will show roles page
    public function index() {
        $roles = Role::orderBy('name', 'DESC')->paginate(25);
        return view('roles.list', [
            'roles' => $roles
        ]);
    }

    // this method will show create role page
    public function create()
    {
        $permissions = Permission::orderBy('name', 'ASC')->get();
        return view('roles.create', [
            'permissions' => $permissions
        ]);
    }
    // this method will store role in database
    public function store(Request $request)
    {
        $validator = FacadesValidator::make($request->all(), [
            'name' => 'required|unique:roles,name|min:3',
        ]);


        if ($validator->passes()) {
            $role = Role::create(['name' => $request->name]);
            
            // attach permissions to the role
            if($request->permissions){
                foreach($request->permissions as $name){
                    $role->givePermissionTo($name);
                }
            }
            return redirect()->route('roles.index')->with('success', 'Roles added successfully.');
        } else {
            return redirect()->route('roles.create')->withInput()->withErrors($validator);
        }
    }

    // this method will show edit role page
    public function edit($id) {
       $role = Role::findorfail($id);
       $hasPermissions = $role->permissions->pluck('name');
       $permissions = Permission::orderBy('name', 'ASC')->get();
       return view('roles.edit', [
           'permissions' => $permissions,
            'hasPermissions' => $hasPermissions,
            'role' => $role
        ]);
    }

    // this method will update role in database
    public function update(Request $request, $id) {
         $role = Role::findorfail($id);
          $validator = FacadesValidator::make($request->all(), [
            'name' => 'required|unique:roles,name,'.$id.',id|min:3',
        ]);

        if ($validator->passes()) {
            $role->name = $request->name;
            $role->save();
        
            // attach permissions to the role
            if($request->permissions){
               $role->syncPermissions($request->permissions);
            }else{
                $role->syncPermissions([]);
            }
            return redirect()->route('roles.index')->with('success', 'Roles updated successfully.');
        } else {
            return redirect()->route('roles.edit', $id)->withInput()->withErrors($validator);
        }
    }

    // this method will delete a role in the database
    public function destroy(Request $request) {
        $id = $request()->id;
        $role = Role::find($id);
        if($role== null){
            Session::flash('error', 'Role not found');
            return response()->json([
                'status' => 'error',
            ]);
        }
        $role->delete();
        Session::flash('success', 'Role deleted successfully');
        return response()->json([
            'status' => 'success',
        ]);
    }
}
