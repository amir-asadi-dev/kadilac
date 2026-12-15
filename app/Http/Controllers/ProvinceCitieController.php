<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProvinceCitieController extends Controller
{
    public function showCities(Request $request)
    {
        $request->validate([
            'provinceId' => ['required', 'integer'],
        ]);

        $cities = province_cities::where('parent', $request->input('provinceId'))->get();

        return response()->json($cities);
    }
}
