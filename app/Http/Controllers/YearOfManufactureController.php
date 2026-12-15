<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\year_of_manufacture;
use App\Models\modell;
use App\Models\year_model_id;

class YearOfManufactureController extends Controller
{
    public function create(){
        $modells = modell::all();
        return view('admin.yaer_of_manufacture.create' , ['modells' => $modells]);
    }
    public function store(Request $request){
        // dd($request->model_id);
       $year = year_of_manufacture::create([
            'year' => $request->year
        ]);
        year_model_id::create([
            'year_id' => $year->id,
            'model_id' => $request->model_id
        ]);
    }
    public function delete(year_of_manufacture $year_of_manufacture){
        $year_of_manufacture->delete();
    }
    public function index(){
        $year_of_manufactures = year_of_manufacture::all();
        return view('admin.year_of_manufacture.list' , ['year_of_manufactures' => $year_of_manufactures]);
    }
    public function edit(year_of_manufacture $year_of_manufacture){
        return view('admin.year_of_manufacture.edit' , ['year_of_manufacture' => $year_of_manufacture]); 
    }
    public function update(Request $request){
        $year_of_manufacture = year_of_manufacture::find($request->id);
        $year_of_manufacture->year = $request->year;
        $year_of_manufacture->save();
    }
}
