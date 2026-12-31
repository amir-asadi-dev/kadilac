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
use Illuminate\Support\Facades\Storage;

class NoticeCarController extends Controller
{
    public function destroyMedia($notice_car_id, $media_id)
{
    // بررسی مالکیت آگهی
    $notice = notice_car::where('id', $notice_car_id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    // بررسی اینکه رسانه متعلق به همین آگهی باشد
    $media = media::where('id', $media_id)
        ->where('notice_id', $notice->id)
        ->firstOrFail();

    // حذف فایل از حافظه
    Storage::disk('public')->delete('notice_img/' . $media->path);

    // حذف رکورد از دیتابیس
    $media->delete();

    return response()->json([
        'success' => true,
        'message' => 'رسانه با موفقیت حذف شد'
    ]);
}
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
        $count = 0;
        $provice = province_cities::find($request->province);
        $city = province_cities::find($request->city);
        // dd($request->all());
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
            'province' => $provice->title,
            'city' => $city->title,
            'description' => $request->description
            ]);
            // dd($request->all());
        if (isset($request->img)) {
            foreach ($request->img as $key => $value_img) {
                $count++;
                // dd($value_img);
                $img_name = Str::uuid() . $value_img->getClientOriginalName();
                $format_img = $value_img->getClientOriginalExtension();
                $value_img->storeAs("notice_img", "$img_name", "public");
                if ($count == 1) {
                    media::create([
                        'path' => $img_name,
                        'is_main' => 1,
                        'notice_id' => $notice->id,
                        'type' => $format_img
                    ]);
                    }else{
                    media::create([
                        'path' => $img_name,
                        'is_main' => 0,
                        'notice_id' => $notice->id,
                        'type' => $format_img
                    ]);
                }
            }
        }
        if (isset($request->video)) {
            foreach ($request->video as $value_video) {
                $video_name = Str::uuid() . $value_video->getClientOriginalName();
                $format_video = $value_video->getClientOriginalExtension();
                // $value_video->storeAs("notice_img", "$img_name", "public");
                $value_video->storeAs("notice_img", $video_name, "public");
                media::create([
                    'path' => $video_name,
                    'notice_id' => $notice->id,
                    'type' => $format_video
                ]);
            }
        }
      
        return to_route("Notice.index")->with('message', 'اگهی خودرو با موفقیت ثبت شد');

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
        $notice = Auth::user()->notice_car;
        return view("admin.notice_car.index", ["notices" => $notice]);
    }
    public function model_tip(Request $request)
    {
        $model = modell::find($request->id);
        return response()->json($model ? $model->tip : []);
    }
    public function edit(notice_car $notice_car)
    {
        $medias = $notice_car->media;
        $city_edit = province_cities::find($notice_car->city);
        $provice_edit = province_cities::find($notice_car->province);
        $brnads = brand::all();
        $body_status = body_status::all();
        $car_colors = car_color::all();
        $provinces = province_cities::where('parent', 0)->get();
        $cities = province_cities::where('parent', 1)->get();
        return view("admin.notice_car.edit", ['provice_edit'=>$provice_edit , 'city_edit' => $city_edit , 'brnads' => $brnads, 'provinces' => $provinces, 'cities' => $cities, 'body_status' => $body_status, "car_colors" => $car_colors , 'notice_car' => $notice_car , 'medias' => $medias]);
    }
    public function update(Request $request){
        $notice_car = notice_car::find($request->id);
          if (isset($request->img)) {
            foreach ($request->img as $value_img) {
                $img_name = Str::uuid() . $value_img->getClientOriginalName();
                $format_img = $value_img->getClientOriginalExtension();
                $value_img->storeAs("notice_img", "$img_name", "public");
                media::create([
                    'path' => $img_name,
                    'notice_id' => $notice_car->id,
                    'type' => $format_img
                ]);
            }
        }
        if (isset($request->video)) {
            foreach ($request->video as $value_video) {
                $video_name = Str::uuid() . $value_video->getClientOriginalName();
                $format_video = $value_video->getClientOriginalExtension();
                $value_video->storeAs("notice_img", $video_name, "public");
                media::create([
                    'path' => $video_name,
                    'notice_id' => $notice_car->id,
                    'type' => $format_video
                ]);
            }
        }
        $provice = province_cities::find($request->province);
        $city = province_cities::find($request->city);
        $notice_car->brand = $request->brand;
        $notice_car->model = $request->model;
        $notice_car->type = $request->type;
        $notice_car->year = $request->year;
        $notice_car->use_car = $request->use_car;
        $notice_car->color_car = $request->car_color;
        $notice_car->body_status = $request->body;
        $notice_car->interior_car = $request->inside_color;
        $notice_car->price = $request->prices;
        $notice_car->province = $provice->title;
        $notice_car->city = $city->title;
        $notice_car->description = $request->description;

        return to_route('Notice.index');
    }
}
