<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tip;
use App\Models\modell;
use App\Models\brand;

class TipController extends Controller
{
     public function create(){
        $models = modell::all();
        $brands = brand::all();
        return view('admin.tip.create' , ['brands' => $brands , 'models' => $models]);
    }
    public function store(Request $request){
        // dd($request->all());
        tip::create([
            'tip' => $request->tip,
            'model_id' => $request->model_id
        ]);
        return redirect()->back()->with("message", "با موفقیت ایجاد شد");
    }
    public function delete(tip $tip){
    //    dd($tip->model->tip);
       $tip->delete();
       return redirect()->back()->with("message", "با موفقیت حذف شد");
    }
    public function index(){
        $tips = tip::all();
        return view('admin.tip.list' , ['tips' => $tips]);
    }
    public function edit(tip $tip){
        $brands = brand::all();
        return view('admin.tip.edit' , ['tip' => $tip , 'brands' => $brands]); 
    }
    public function update(Request $request){
        $tip = tip::find($request->id);
        $tip->tip = $request->tip;
        $tip->model_id = $request->model_id;
        $tip->save();
        return redirect()->back()->with("message", "با موفقیت آپدیت شد");
    }
    //  public function showmodels(Request $request)
    // {
    //     $brand = brand::find($request->brand_id);
    //     Log::info($brand);
    //     $request->validate([
    //         'brand_id' => ['required', 'integer'],
    //     ]);
    //     return response()->json($brand->model);
    // }
}
