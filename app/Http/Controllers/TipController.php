<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tip;
use App\Models\modell;

class TipController extends Controller
{
     public function create(){
        $modells = modell::all();
        $tips = tip::all();
        return view('admin.tip.create' , ['tips' => $tips , 'modells' => $modells]);
    }
    public function store(Request $request){
        // dd($request->all());
        tip::create([
            'tip' => $request->tip,
            'model_id' => $request->model_id
        ]);
    }
    public function delete(tip $tip){
        $tip->delete();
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
