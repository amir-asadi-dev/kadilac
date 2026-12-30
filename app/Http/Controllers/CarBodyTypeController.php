<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\car_body_type;
use Illuminate\Support\Str;

class CarBodyTypeController extends Controller
{
     public function create(){
        return view('admin.car_body_type.create');
    }
    public function store(Request $request){
        // dd($request->all());

        if (isset($request->file)) {
            $img_name=Str::uuid().$request->file->getClientOriginalName();
            $format=$request->file->getClientOriginalExtension();
            $request->file->storeAs("car_bodys","$img_name","public");
        }
        car_body_type::create([
            'title' => $request->title,
            'is_active' => $request->is_active,
            'show_in_home' => $request->show_in_home,
            'img_body' => $img_name
        ]);
        return redirect()->back()->with("message", "با موفقیت ایجاد شد");
    }
    public function delete(car_body_type $car_body_type){
        $car_body_type->delete();
        return redirect()->back()->with("message", "با موفقیت حذف شد");
    }
    public function index(){
        $car_body_types = car_body_type::all();
        return view('admin.car_body_type.list' , ['car_body_types' => $car_body_types]);
    }
    public function edit(car_body_type $car_body_type){
        return view('admin.car_body_type.edit' , ['car_body_type' => $car_body_type]); 
    }
    public function update(Request $request){
        $car_body_type = car_body_type::find($request->id);
         if (isset($request->file)) {
            $img_name=Str::uuid().$request->file->getClientOriginalName();
            $format=$request->file->getClientOriginalExtension();
            $request->file->storeAs("car_bodys","$img_name","public");
            $car_body_type->title = $img_name;
        }
        $car_body_type->title = $request->title;
        $car_body_type->is_active = $request->is_active;
        $car_body_type->show_in_home = $request->show_in_home;
        $car_body_type->save();
        return redirect()->back()->with("message", "با موفقیت آپدیت شد");
    }
}
