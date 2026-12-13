<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\engine_displacement;

class EngineDisplacementController extends Controller
{
    public function create(){
        return view('admin.engine_displacement.create');
    }
    public function store(Request $request){
        engine_displacement::create([
            'title' => $request->title,
            'summry' => $request->summry
        ]);
    }
    public function delete(engine_displacement $engine_displacement){
        $engine_displacement->delete();
    }
    public function index(){
        $engine_displacements = engine_displacement::all();
        return view('admin.engine_displacement.list' , ['engine_displacements' => $engine_displacements]);
    }
    public function edit(engine_displacement $engine_displacement){
        return view('admin.engine_displacement.edit' , ['engine_displacement' => $engine_displacement]); 
    }
    public function update(Request $request){
        $engine_displacement = engine_displacement::find($request->id);
        $engine_displacement->title = $request->title;
        $engine_displacement->summry = $request->summry;
        $engine_displacement->save();
    }
}
