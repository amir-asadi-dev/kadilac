<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\notice_car;
use App\Models\brand;
use App\Models\modell;
use App\Models\province_cities;
use App\Models\car_color;
use App\Models\body_status;
use App\Models\media;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Log;

class NoticeCarController extends Controller
{
    public function create()
    {
        $brnads = brand::all();
        $body_status = body_status::all();
        $car_colors = car_color::all();
        $provinces = province_cities::where('parent', 0)->get();
        $cities = province_cities::where('parent', 1)->get();
        return view("admin.notice_car.form", ['brnads' => $brnads, 'provinces' => $provinces, 'cities' => $cities, 'body_status' => $body_status, "car_colors" => $car_colors]);
       
        // return view("form");
        // return view("notice_car.create");
    }
    public function store(Request $request)
    {
        $notice = notice_car::create([
            'user_id' => Auth::user()->id,
            'brand' => $request->brand,
            'model' => $request->model,
            'type' => $request->type,
            'year' => $request->year,
            'use_car' => $request->use_car,
            'color_car' => $request->car_color,
            'body_status' => $request->body,
            'interior_car' => $request->inside_color,
            'price' => $request->prices,
            'province' => $request->province,
            'city' => $request->city,
            'description' => $request->description
            ]);
            // dd($request->all());
        if (isset($request->img)) {
            foreach ($request->img as $value_img) {
                // dd($value_img);
                $img_name = Str::uuid() . $value_img->getClientOriginalName();
                $format_img = $value_img->getClientOriginalExtension();
                $value_img->storeAs("notice_img", "$img_name", "public");
                media::create([
                    'path' => $img_name,
                    'notice_id' => $notice->id,
                    'type' => $format_img
                ]);
            }
        }
        if (isset($request->video)) {
            foreach ($request->video as $value_video) {
                $video_name = Str::uuid() . $value_video->getClientOriginalName();
                $format_video = $value_video->getClientOriginalExtension();
                $value_video->storeAs("notice_img", "$img_name", "public");
                media::create([
                    'path' => $video_name,
                    'notice_id' => $notice->id,
                    'type' => $format_video
                ]);
            }
        }
        return back()->with('message', 'اگهی خودرو با موفقیت ثبت شد');
    }
    public function brnad_model(Request $request)
    {
        $brand = brand::find($request->id);
        return response()->json($brand->model);
    }
    public function year_model(Request $request)
    {
        $model = modell::find($request->id);
        $true_or_fals = 0;
        return response()->json($model->year);
    }
    public function showCities(Request $request)
    {
        $request->validate([
            'provinceId' => ['required', 'integer'],
        ]);

        $cities = province_cities::where('parent', $request->input('provinceId'))->get();

        return response()->json($cities);
    }
    public function index()
    {
        $notice = notice_car::all();
        return view("admin.notice_car.index", ["notices" => $notice]);
    }
    public function model_tip(Request $request)
    {
        $model = modell::find($request->id);
        return response()->json($model ? $model->tip : []);
    }
    public function edit(notice_car $notice_car)
    {
        // dd($notice_car);
        $brnads = brand::all();
        $body_status = body_status::all();
        $car_colors = car_color::all();
        $provinces = province_cities::where('parent', 0)->get();
        $cities = province_cities::where('parent', 1)->get();
        return view("admin.notice_car.edit", ['brnads' => $brnads, 'provinces' => $provinces, 'cities' => $cities, 'body_status' => $body_status, "car_colors" => $car_colors , 'notice_car' => $notice_car]);
    }
    public function update(Request $request){
        dd($request->all());
    }
}
