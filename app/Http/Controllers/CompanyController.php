<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\company;


class CompanyController extends Controller
{
     public function create(){
        return view('admin.company.create');
    }
    public function store(Request $request){
        if (isset($request->file)) {
            $img_name=Str::uuid().$request->file->getClientOriginalName();
            $format=$request->file->getClientOriginalExtension();
            $request->file->storeAs("company_imgs","$img_name","public");
        }
        company::create([
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => $request->is_active,
            'show_in_home' => $request->show_in_home,
            'img_company' => $img_name
        ]);
        return redirect()->back()->with("message", "با موفقیت ایجاد شد");
    }
    public function delete(company $company){
        $company->delete();
        return redirect()->back()->with("message", "با موفقیت حذف شد");
    }
    public function index(){
        $companys = company::all();
        return view('admin.company.list' , ['companys' => $companys]);
    }
    public function edit(company $company){
        return view('admin.company.edit' , ['company' => $company]); 
    }
    public function update(Request $request){
        $company = company::find($request->id);
        if (isset($request->file)) {
            $img_name=Str::uuid().$request->file->getClientOriginalName();
            $format=$request->file->getClientOriginalExtension();
            $request->file->storeAs("company_imgs","$img_name","public");
            $company->img_company = $img_name;
        }
        $company->title = $request->title;
        $company->description = $request->description;
        $company->is_active = $request->is_active;
        $company->show_in_home = $request->show_in_home;
        $company->save();
        return redirect()->back()->with("message", "با موفقیت آپدیت شد");
    }
}
