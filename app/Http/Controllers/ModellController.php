<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\modell;
use App\Models\brand;
use Log;

class modellController extends Controller
{
      public function create(){
        $brands = brand::all();
        $models = modell::all();
        return view('admin.modell.create' , ['brands' => $brands]);
    }
    public function store(Request $request){
        modell::create([
            'title' => $request->title,
            'brand_id' => $request->brand_id
        ]);
        return redirect()->back()->with("message", "با موفقیت ایجاد شد");
    }
    public function delete(modell $modell){
        $modell->delete();
        return redirect()->back()->with("message", "با موفقیت حذف شد");
    }
    public function index(){
        $modells = modell::all();
        return view('admin.modell.list' , ['modells' => $modells]);
    }
    public function edit(modell $modell){
        $brands = brand::all();
        return view('admin.modell.edit' , ['modell' => $modell , 'brands' => $brands]); 
    }
    public function update(Request $request){
        $modell = modell::find($request->id);
        $modell->title = $request->title;
        $modell->brand_id = $request->brand_id;
        $modell->save();
        return redirect()->back()->with("message", "با موفقیت آپدیت شد");
    }
     public function showmodels(Request $request)
    {
        $brand = brand::find($request->brand_id);
        Log::info($brand);
        $request->validate([
            'brand_id' => ['required', 'integer'],
        ]);
        return response()->json($brand->model);
    }
}
