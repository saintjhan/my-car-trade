<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Model as CarModel;
use Illuminate\Http\Request;

class OptionsController extends Controller
{
    public function citiesByState(Request $request)
    {
        $cities = City::where('state_id', $request->query('state_id'))
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($cities);
    }

    public function modelsByMaker(Request $request)
    {
        $models = CarModel::where('maker_id', $request->query('maker_id'))
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($models);
    }
}