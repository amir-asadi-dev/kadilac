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
use Illuminate\Support\Facades\Storage;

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
        $user = User::where("phoneNumber", $phone)->first();
        if ($user) {
            return response()->json(false);
        } else {
            $code = rand(1000, 10000);
            phone_code::upsert(["phoneNumber" => $phone, "code" => $code], ["phoneNumber"], ["code"]);
            $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Api-Key: M1MIQPQ9s85i6dxdzTeRGx9t87AtRQJlXNiu01e7awuQz94TkI',
                'Content-Type: application/json'
            ]);
            $payload = [
                'code' => '7fvdx77gveizxqn',
                'attributes' => [
                    'activation_code' => $code,
                ],
                'recipient' => $phone,
                'line_number' => '50002178584000',
                'number_format' => 'english'
            ];
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            $response = curl_exec($ch);
            return response()->json(["time" => 60, "status" => true, "phone" => $phone]);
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
        User::create([
            "password" => Hash::make($request->password),
            "phoneNumber" => $request->phoneNumber
        ]);
        $us = User::where("phoneNumber", $request->phoneNumber)->first();
        Auth::login($us);
        $this->deleteCodeWithfunctionCreate($request->phoneNumber);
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
            $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Api-Key: M1MIQPQ9s85i6dxdzTeRGx9t87AtRQJlXNiu01e7awuQz94TkI',
                'Content-Type: application/json'
            ]);
            $payload = [
                'code' => '7fvdx77gveizxqn',
                'attributes' => [
                    'activation_code' => $code,
                ],
                'recipient' => $request->phone,
                'line_number' => '50002178584000',
                'number_format' => 'english'
            ];
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            $response = curl_exec($ch);
            return response()->json(["time" => 60, "type" => "sms", "status" => true, "phone" => $request->phone]);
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
        // dd($request->all());
        $user = User::where("phoneNumber", $request->phoneNumber)->first();
        if ($user) {
            return redirect()->back()->with('message', 'این کاربر وجود داره');
        } else {
            if ($request->img) {
                $imgName = Request()->img->getClientOriginalName();
                $imgg = $request->file("img")->storeAs(
                    "image",
                    Str::uuid() . $imgName,
                    "public"
                );
            }
            $user = User::create([
                "name" => $request->name ? $request->name : null,
                "family" => $request->family ? $request->family : null,
                "password" => Hash::make($request->password),
                "phoneNumber" => $request->phoneNumber,
                "email" => $request->email ? $request->email : null,
                "nationalCode" => $request->nationalCode ? $request->nationalCode : null,
                "img" => $request->img ? $imgg : null
            ]);
            if (!$request->role == 0) {
                role_user::create([
                    "user_id" => $user->id,
                    "role_id" => $request->role
                ]);
            }
            return redirect()->back()->with(
                'message',
                'کاربر با موفقیت ایجاد شد'
            );
        }
    }
    public function list()
    {
        $user = User::all()->load("roles");
        return view("admin.User.userList", ["users" => $user]);
    }
    public function delete(User $id)
    {
        if($id->img){
            Storage::disk("public")->delete($id->img);
        }
        if($id->role){
            $role_user = role_user::where("user_id", $id->id)->first();
            $role_user->delete();
        }
        $id->delete();
        return redirect()->back()->with("message", "کاربر با موفقیت حذف شد");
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
        return redirect()->back()->with('success', 'اطلاعات کاربر با موفقیت ویرایش شد');
    }
    public function profile()
    {
        $user = User::find(Auth::user()->id);
        return view("publicPage.profile", ["user" => $user]);
    }
    public function logincon()
    {
        return view("ErrorePage.logincon");
    }
    public function checkCreateRole(Request $request)
    {
        $roleName = $request->input("roleName");
        $isRole = Role::where("title", $roleName)->first();
        if (!$isRole) {
            return response()->json(['status' => true]);
        }
    }
    public function checkIsUser(Request $request)
    {
        $phoneNumber = $request->input("phoneNumber");
        $isUser = User::where("phoneNumber", $phoneNumber)->first();
        if ($isUser) {
            return response()->json(false);
        } else if (!$isUser) {
            return response()->json(true);
        }
    }
    public function editeProfile(User $id)
    {
        return view("publicPage.editeProfile", ['user' => $id]);
    }
    public function updateProfile(Request $request)
    {
        $user = User::where("id", $request->id)->first();
        if ($request->file) {

            $imgName = Request()->file->getClientOriginalName();
            $imgg = $request->file("file")->storeAs(
                "image",
                Str::uuid() . $imgName,
                "public"
            );
        }
        $user->img = $request->file ? $imgg : $user->img;
        $user->name = $request->name ? $request->name : $user->name;
        $user->family = $request->family ? $request->family : $user->family;
        $user->phoneNumber = $request->phoneNumber ? $request->phoneNumber : $user->phoneNumber;
        $user->email = $request->email ? $request->email : $user->email;
        $user->nationalCode = $request->nationalCode ? $request->nationalCode : $user->nationalCode;
        $user->password = $request->password ? Hash::make($request->password) : $user->password;
        $user->save();
        return to_route("User.profile");
    }
    public function single(User $id){
        return view("admin.User.single", ["user"=>$id]);
    }
}