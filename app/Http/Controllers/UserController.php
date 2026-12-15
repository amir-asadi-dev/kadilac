<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\phone_code;
use App\Models\Role;
use App\Models\Permission;
use App\Models\role_permission;
use App\Models\role_user;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function loginPage()
    {
        return view("loginPage");
    }
    public function signupPage()
    {
        return view("signupPage");
    }

    public function sendsignupCode(Request $request)
    {
        $phone = $request->input("phone");
        // return response()->json($phone);
        // die();
        $user = User::where("phoneNumber", $phone)->first();
        // return response()->json($user);
        if ($user) {
            return response()->json(false);
        } else {
            $code = rand(1000, 10000);
            phone_code::upsert(["phoneNumber" => $phone, "code" => $code], ["phoneNumber"], ["code"]);
            return response()->json(["time" => 60, "status" => true, "phone" => $phone]);
            // $apiKey = 'YTBhZjhlNDAtZGI1Zi00ZWQ1LTkwNmYtZWU2MWFhYTkzY2M0NTcxZGQ3ZjY2Yzk1MmNjZmFiM2M2ZjVmNjBhMDg2MTQ=';
            // $client = new \IPPanel\Client($apiKey);
            // $patternValue = [
            //     "activation_code" => $code
            // ];
            // $client->sendPattern(
            //     '7fvdx77gveizxqn',
            //     '+983000505',
            //     $request->phoneNumber,
            //     $patternValue
            // );
            // return response()->json(["time" => 60, "status" => true]);
        }
    }
    public function deletCode(Request $request)
    {
        $phone = $request->input("phone");
        $number = phone_code::where("phoneNumber", $phone)->first();
        $number->delete();
    }
    public function checkCode(Request $request)
    {
        $phone = User::where("phoneNumber", $request->phone)->first();
        $code_phone = phone_code::where("phoneNumber", $request->phone)->first();

        if ($phone) {
            return response()->json(["type" => "phone", "status" => false]);
        }
        if (!$phone) {
            if (!$code_phone || $code_phone->code != $request->code) {
                return response()->json(["type" => "code", "status" => false]);
            } else {
                return response()->json(["type" => "code", "status" => true]);
            }
        }
    }
    public function create(Request $request)
    {
        // $user = User::where("phoneNumber", $request->phoneNumber)->first();
        User::create([
            "password" => Hash::make($request->password),
            "phoneNumber" => $request->phoneNumber
        ]);
        $us = User::where("phoneNumber", $request->phoneNumber)->first();
        Auth::login($us);
        $this->deleteCodeWithfunctionCreate($request->phoneNumber);
        // dd(Auth::user());
        return to_route('home');
    }
    public function deleteCodeWithfunctionCreate($phone)
    {
        $number = phone_code::where("phoneNumber", $phone)->first();
        $number->delete();
    }
    public function logOut(User $id)
    {
        Auth::logout($id);
        return to_route("home");
    }
    public function sendLoginCode(Request $request)
    {
        $user = User::where("phoneNumber", $request->phone)->first();
        if (!$user) {
            return response()->json(["status" => false, "type" => "user"]);
        } else {
            $code = rand(1000, 10000);
            phone_code::upsert(["phoneNumber" => $request->phone, "code" => $code], ["phoneNumber"], ["code"]);
            return response()->json(["time" => 60, "type" => "sms", "status" => true, "phone" => $request->phone]);
            // $apiKey = 'YTBhZjhlNDAtZGI1Zi00ZWQ1LTkwNmYtZWU2MWFhYTkzY2M0NTcxZGQ3ZjY2Yzk1MmNjZmFiM2M2ZjVmNjBhMDg2MTQ=';
            // $client = new \IPPanel\Client($apiKey);
            // $patternValue = [
            //     "activation_code" => $code
            // ];
            // $client->sendPattern(
            //     '7fvdx77gveizxqn',
            //     '+983000505',
            //     $request->phoneNumber,
            //     $patternValue
            // );
        }
    }
    public function checkLoginCode(Request $request)
    {
        $phone = User::where("phoneNumber", $request->phone)->first();
        $code_phone = phone_code::where("phoneNumber", $request->phone)->first();

        if (!$phone) {
            return response()->json(["type" => "phone", "status" => false]);
        }
        if ($phone) {
            if (!$code_phone || $code_phone->code != $request->code) {
                return response()->json(["type" => "code", "status" => false]);
            } else {
                return response()->json(["type" => "code", "status" => true]);
            }
        }
    }
    public function login(Request $request)
    {
        $user = User::where("phoneNumber", $request->phoneNumber)->first();
        Auth::login($user);
        if (!$request->password) {
            $this->deleteCodeWithfunctionCreate($request->phoneNumber);
        }
        return to_route("home");
    }
    public function checkLoginPass(Request $request)
    {
        $phone = $request->input("phone");
        $password = $request->input("password");
        $phoneUser = User::where("phoneNumber", $phone)->first();
        if (!$phoneUser) {
            return response()->json(["type" => "phone", "status" => false]);
        }
        if ($phoneUser) {
            if (Hash::check($password, $phoneUser->password)) {
                return response()->json(["type" => "pass", "status" => true]);
            } else {
                return response()->json(["type" => "pass", "status" => false]);
            }
        }
    }
    public function userCreate()
    {
        $rols = Role::all();
        return view("admin.User.userCreate", ["rols" => $rols]);
    }
    public function createUser(Request $request)
    {
        $user = User::where("phoneNumber", $request->phoneNumber)->first();
        if ($user) {
            return redirect()->back()->with('message', 'این کاربر وجود داره');
        } else {
            $imgName = Request()->img->getClientOriginalName();
            $imgg = $request->file("img")->storeAs(
                "image",
                Str::uuid() . $imgName,
                "public"
            );
            $user = User::create([
                "name" => $request->name,
                "family" => $request->family,
                "password" => Hash::make($request->password),
                "phoneNumber" => $request->phoneNumber,
                "email" => $request->email,
                "nationalCode" => $request->nationalCode,
                "img" => $imgg
            ]);
            role_user::create([
                "user_id" => $user->id,
                "role_id" => $request->role
            ]);
            return redirect()->back()->with(
                'message',
                'کاربر با موفقیت ایجاد شد'
            );
        }

    }
    public function list()
    {
        $user = User::all();
        return view("admin.User.userList", ["users" => $user]);
    }
    public function delete(User $id)
    {
        $id->delete();
        return to_route("User.list");
    }
    public function edite(User $id)
    {
        if (!$id) {
            return redirect()->back()->with("message", "این کاربر و جود ندارد");
        }
        $roles = Role::all();
        return view("admin.User.userEdite", ["user" => $id, "roles" => $roles]);
    }
    public function update(Request $request)
    {
        $user = User::where("id", $request->id)->first()->load("roles");

        if ($user->roles->isEmpty()) {
            Role_user::create([
                "user_id" => $user->id,
                "role_id" => $request->role
            ]);
        } else {
            foreach ($user->roles as $rol) {
                $rol->pivot->role_id = $request->role;
                $rol->pivot->save();
            }
        }
        $user->name = $request->name ? $request->name : $user->name;
        $user->family = $request->family ? $request->family : $user->family;
        $user->phoneNumber = $request->phoneNumber ? $request->phoneNumber : $user->phoneNumber;
        $user->email = $request->email ? $request->email : $user->email;
        $user->nationalCode = $request->nationalCode ? $request->nationalCode : $user->nationalCode;
        $user->password = $request->password ? Hash::make($request->password) : $user->password;
        $user->save();
        return to_route("User.list");
    }
    public function profile()
    {
        return view("publicPage.profile");
    }
    public function role()
    {
        $permis = Permission::all();
        return view("admin.User.role", ["permis" => $permis]);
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
    }
    public function logincon()
    {
        return view("ErrorePage.logincon");
    }
}