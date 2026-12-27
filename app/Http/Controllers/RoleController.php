<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\role_permission;

class RoleController extends Controller
{
    public function role()
    {
        $permis = Permission::all();
        return view("admin.Role.role", ["permis" => $permis]);
    }
    public function createRol(Request $request)
    {
        $role = Role::create(['title' => $request->role]);
        foreach ($request->permi as $per) {
            role_permission::create([
                "role_id" => $role->id,
                "permissions_id" => $per
            ]);
        }
        return redirect()->back()->with("message", "با موفقیت ثبت شد");
    }
    public function list()
    {
        $roles = Role::all()->load("permissions");

        return view('admin.Role.roleList', ["roles" => $roles]);
    }
    public function single(Role $id)
    {
        return view("admin.Role.roleSingle", ["role" => $id]);
    }
    public function edite(Role $id)
    {
        $p = Permission::all();
        return view("admin.Role.roleEdite", ["role" => $id, "permis" => $p]);
    }


    public function update(Request $request)
    {
        $request->validate([
            'role' => 'required|string|min:2',
            'permi' => 'required|array|min:1',
            'permi.*' => 'exists:permissions,id',
        ], [
            'role.required' => 'لطفاً نام نقش را وارد کنید.',
            'role.min' => 'نام نقش باید حداقل ۲ حرف باشد.',
            'permi.required' => 'لطفاً حداقل یک مجوز انتخاب کنید.',
            'permi.min' => 'لطفاً حداقل یک مجوز انتخاب کنید.',
            'permi.*.exists' => 'یکی از مجوزهای انتخاب‌شده معتبر نیست.',
        ]);


        $role = Role::findOrFail($request->id);

        $role->title = $request->role;

        $role->save();


        // حذف مجوزهای قبلی
        role_permission::where('role_id', $role->id)->delete();


        // ثبت مجوزهای جدید
        foreach ($request->permi as $permissionId) {

            role_permission::create([
                'role_id' => $role->id,
                'permissions_id' => $permissionId
            ]);

        }
        return redirect()
            ->route('Role.list')
            ->with('message', 'نقش با موفقیت ویرایش شد.');
    }

    public function delete(Role $id)
    {
        $x = role_permission::where("role_id", $id->id)->first();
        $x->delete();
        $id->delete();
        return redirect()->route('Role.list')->with('message', 'نقش با موفقیت حذف شد.');
    }
}