<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\brand;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function create()
    {
        return view('admin.brand.create');
    }
    public function store(Request $request)
    {
        if (isset($request->file)) {
            $img_name = Str::uuid() . $request->file->getClientOriginalName();
            $format = $request->file->getClientOriginalExtension();
            $request->file->storeAs("brands", "$img_name", "public");
        }
        brand::create([
            'title' => $request->title,
            'description' => $request->description,
            'img_path' => $img_name,
            'is_active' => $request->is_active,
            'show_in_home' => $request->show_in_home
        ]);
        // dd($request->title);
        return to_route("brand.index")->with("message", "برند جدید با موفقیت ثبت شد.");
    }
    public function delete(brand $brand)
    {
        $brand->delete();
        return to_route("brand.index")->with("message", "برند با موفقیت حذف شد.");
    }
    public function index()
    {
        $brands = brand::all();
        return view('admin.brand.list', ['brands' => $brands]);
    }
    public function edit(brand $brand)
    {
        return view('admin.brand.edit', ['brand' => $brand]);
    }
    public function update(Request $request)
    {
        $brand = brand::find($request->id);
        if (isset($request->file)) {
            $img_name = Str::uuid() . $request->file->getClientOriginalName();
            $format = $request->file->getClientOriginalExtension();
            $request->file->storeAs("brands", "$img_name", "public");
            $brand->img_path = $img_name;
        }
        $brand->title = $request->title;
        $brand->description = $request->description;
        $brand->is_active = $request->is_active;
        $brand->show_in_home = $request->show_in_home;
        $brand->save();
        return to_route("brand.index")->with("message", "اطلاعات برند با موفقیت به‌روزرسانی شد.");
    }
    public function single(brand $id){
        return view("admin.brand.single", ["brand"=>$id]);
    }
}
