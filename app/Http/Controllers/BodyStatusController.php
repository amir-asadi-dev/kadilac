<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\body_status;

class BodyStatusController extends Controller
{
     public function create(){
        return view('admin.body_status.create');
    }
    public function store(Request $request){
        body_status::create([
            'title' => $request->title,
            'summry' => $request->summry
        ]);
    }
    public function delete(body_status $body_status){
        $body_status->delete();
    }
    public function index(){
        $body_statuss = body_status::all();
        return view('admin.body_status.list' , ['body_statuss' => $body_statuss]);
    }
    public function edit(body_status $body_status){
        return view('admin.body_status.edit' , ['body_status' => $body_status]); 
    }
    public function update(Request $request){
        $body_status = body_status::find($request->id);
        $body_status->title = $request->title;
        $body_status->summry = $request->summry;
        $body_status->save();
    }
}
