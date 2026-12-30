<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\country_of_manufacture;
use Illuminate\Support\Str;

class CountryOfManufactureController extends Controller
{
      public function create(){
        return view('admin.country_of_manufacture.create');
    }
    public function store(Request $request){
        if (isset($request->file)) {
            $img_name=Str::uuid().$request->file->getClientOriginalName();
            $format=$request->file->getClientOriginalExtension();
            $request->file->storeAs("country_imgs","$img_name","public");
        }
        country_of_manufacture::create([
            'title' => $request->title,
            'is_active' => $request->is_active,
            'show_in_home' => $request->show_in_home,
            'description' => $request->description,
            'img_country' => $img_name
        ]);
        return redirect()->back()->with("message", "با موفقیت ایجاد شد");
    }
    public function delete(country_of_manufacture $country_of_manufacture){
        $country_of_manufacture->delete();
        return redirect()->back()->with("message", "با موفقیت حذف شد");
    }
    public function index(){
        $country_of_manufactures = country_of_manufacture::all();
        return view('admin.country_of_manufacture.list' , ['country_of_manufactures' => $country_of_manufactures]);
    }
    public function edit(country_of_manufacture $country_of_manufacture){
        return view('admin.country_of_manufacture.edit' , ['country_of_manufacture' => $country_of_manufacture]); 
    }
    public function update(Request $request){
        $country_of_manufacture = country_of_manufacture::find($request->id);
        if (isset($request->file)) {
            $img_name=Str::uuid().$request->file->getClientOriginalName();
            $format=$request->file->getClientOriginalExtension();
            $request->file->storeAs("country_imgs","$img_name","public");
            $country_of_manufacture->img_country = $img_name;
        }
        $country_of_manufacture->title = $request->title;
        $country_of_manufacture->description = $request->description;
        $country_of_manufacture->is_active = $request->is_active;
        $country_of_manufacture->show_in_home = $request->show_in_home;
        $country_of_manufacture->save();
        return redirect()->back()->with("message", "با موفقیت آپدیت شد");
    }
}
