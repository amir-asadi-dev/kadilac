<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\modell;
use App\Models\brand;


class modellController extends Controller
{
      public function create(){
        $brands = brand::all();
        return view('admin.modell.create' , ['brands' => $brands]);
    }
    public function store(Request $request){
        modell::create([
            'title' => $request->title,
            'brand_id' => $request->brand_id
        ]);
    }
    public function delete(modell $modell){
        $modell->delete();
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
    }
}
