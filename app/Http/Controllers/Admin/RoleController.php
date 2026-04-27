<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class RoleController extends Controller
{
	public function index()
	{
		$pageTitle = 'Role Permissions';
		$roles     = Role::searchable(['name'])->withCount(['staffs' => function ($q) {
			return $q->where('username', '!=', 'dev');
		}])->latest()->paginate(getPaginate());
		$emptyMessage = 'No Role found';

		return view('admin.role.index', compact('pageTitle', 'roles', 'emptyMessage'));
	}
	public function create($id = null)
	{
		if ($id) {
			$role      = Role::findOrFail($id);
			$pageTitle = 'Edit Role: ' . $role->name;
		} else {
			$pageTitle = 'Add Role';
			$role      = new Role();
		}
		$rolePermissions    = json_decode(file_get_contents(resource_path('views/partials/role-permissions.json')));
		$chunkedPermissions = array_chunk($rolePermissions, ceil(count($rolePermissions) / 3));
		return view('admin.role.create', compact('pageTitle', 'role', 'chunkedPermissions'));
	}

	public function store(Request $request, $id = null)
	{

		$request->validate([
			"name"       => "required|string|max:255",
			"status"     => "nullable|in:on",
			"superadmin" => "nullable|in:on",
			"access"     => "nullable|array",
		]);

		if ($id) {
			$role = Role::findOrFail($id);
			$notification = 'Role updated successfully';
		} else {
			$role = new Role();
			$notification = 'Role created successfully';
		}

		if ($role->superadmin && auth('admin')->id() != 1) {
			$notify[] = ['error', 'Only a Superadmin has the authority to update Superadmin rules'];
			return back()->withNotify($notify);
		}

		$role->name        = $request->name;
		$role->status      = $request->status     == 'on' ? 1 : 0;
		$role->superadmin  = $request->superadmin == 'on' ? 1 : 0;
		$role->permissions = $request->superadmin == 'on' ? null : $request->access;
		$role->save();

		$notify[] = ['success', $notification];
		return back()->withNotify($notify);
	}

	public function staff()
	{
		$pageTitle     = 'Manage Staff';
		$staffs        = Admin::paginate(getPaginate());
		$roles         = Role::where('status', 1)->get();
		$emptyMessage  = 'No Role found';

		return view('admin.role.staff', compact('pageTitle', 'staffs', 'emptyMessage', 'roles'));
	}

	public function assign(Request $request, $id)
	{
		$request->validate([
			'role_id' => 'required|integer|gt:0|exists:roles,id'
		]);

		$admin = Admin::findOrFail($id);
		$admin->role_id = $request->role_id;
		$admin->save();

		$notify[] = ['success', "Role assigned successfully"];
		return back()->withNotify($notify);
	}
	
	public function saveStaff(Request $request, $id=0)
	{
	     if(auth('admin')->id() != 1){
            abort(404);
        }
	    
	    $this->validation($request, $id);

        if (!$id) {
            $admin        = new Admin();
            $notification = 'New staff added successfully';
        } else {
            $admin        = Admin::findOrFail($id);
            $notification = 'Staff updated successfully';
        }
        
        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }
        
        $admin->name     = $request->name;
        $admin->username = $request->username;
        $admin->email    = $request->email;
        $admin->role_id    = $request->role_id;
        $admin->save();


        $notify[]=['success', $notification];
        return back()->withNotify($notify);
	}
	
	private function validation($request, $id)
    {
        $passwordValidation = $id ? 'nullable' : 'required';

        $request->validate([
            'name'     => 'required',
            'username' => 'required|alpha_dash|unique:admins,username,' . $id,
            'email'    => 'required|email|max:191|unique:admins,email,' . $id,
            'password' => "$passwordValidation|min:6",
            'role_id'  => 'required|integer'
        ]);
    }
	
	
}
