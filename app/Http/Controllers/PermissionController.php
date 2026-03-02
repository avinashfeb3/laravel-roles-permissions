<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use  Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware():array
    {
        return [
            new Middleware('permission:view permissions', only:(['index'])),
            new Middleware('permission:create permissions', only:(['create'])),
            new Middleware('permission:edit permissions', only:(['edit'])),
            new Middleware('permission:delete permissions', only:(['destroy'])),
        ];
    }

    // this method will list all permissions
    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'ASC')->paginate(10);
       return view('permission.list', ['permissions' => $permissions]);
    }

    // this method will create a new permission
       public function create()
    {
        return view('permission.create');
    }

    // this method will store a new permission
    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions,name|min:10',
        ]);


        if ($validator->passes()) {
            Permission::create(['name' => $request->name]);
            return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
        }else{
            return redirect()->route('permissions.create')->withInput()->withErrors($validator);
        }
    }

    // this method will show a edit permission page
       public function edit($id)
    {
        $permission = Permission::findorFail($id);
        return view('permission.edit', ['permission' => $permission]);
    }

    // this method will update a permission
    public function update(Request $request, $id){
          $permission = Permission::findorFail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:permissions,name,'.$id.',id',
        ]);


        if ($validator->passes()) {
            // Permission::create(['name' => $request->name]);
            $permission->name = $request->name;
            $permission->save();
            return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
        }else{
            return redirect()->route('permissions.edit', $id)->withInput()->withErrors($validator);
        }
    }

    // this method will delete a permission
    public function destroy(Request $request){
        $id = $request->id;
        $permission = Permission::find($id);

        if($permission == null){
            session()->flash('error', 'Permission not found.');
            return response()-> json([
                'status' => false,
            ]);
        }
        $permission->delete();
        session()->flash('success', 'Permission deleted successfully.');
           return response()-> json([
                'status' => true,
            ]);

    }
}

