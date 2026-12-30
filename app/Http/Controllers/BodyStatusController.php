<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\body_status;

class BodyStatusController extends Controller
{
    public function create()
    {
        return view('admin.body_status.create');
    }
    public function store(Request $request)
    {
        // dd($request->body_status);
        body_status::create([
            'body_status' => $request->body_status,
            'color_car' => $request->color_car,
            'interior_car' => $request->interior_car
        ]);
        return redirect()->back()->with('message', 'وضعیت بدنه با موفقیت اضافه شد');
    }
    public function delete(body_status $body_status)
    {
        $body_status->delete();
    }
    public function index()
    {
        $body_statuss = body_status::all();
        return view('admin.body_status.list', ['body_statuss' => $body_statuss]);
    }
    public function edit(body_status $body_status)
    {
        return view('admin.body_status.edit', ['body_status' => $body_status]);
    }
    public function update(Request $request)
    {
        $body_status = body_status::find($request->id);
        $body_status->title = $request->title;
        $body_status->summry = $request->summry;
        $body_status->save();
        return redirect()->back()->with('message', 'وضعیت بدنه با موفقیت آپدیت شد');
    }
    public function create_color_car()
    {
        return view('admin.body_status.crate_color_car');
    }
    public function create_interior_color()
    {
        return view('admin.body_status.crate_interior_color');
    }
    public function store_color_car(Request $request)
    {
        // dd($request->color_car);
        body_status::create([
            'color_car' => $request->color_car
        ]);
        return redirect()->back()->with('message', 'رنگ جدید خودرو با موفقیت اضافه شد');
    }
    public function store_interior_color(Request $request)
    {
        body_status::create([
            'interior_car' => $request->interior_color
        ]);
        return redirect()->back()->with('message', 'رنگ جدید داخل خودرو با موفقیت اضافه شد');
    }
}
