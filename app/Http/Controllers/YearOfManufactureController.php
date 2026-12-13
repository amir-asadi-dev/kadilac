<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\year_of_manufacture;


class YearOfManufactureController extends Controller
{
    public function create(){
        return view('admin.year_of_manufacture.create');
    }
    public function store(Request $request){
        year_of_manufacture::create([
            'yaer' => $request->year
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
