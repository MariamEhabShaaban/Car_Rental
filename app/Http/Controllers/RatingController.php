<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function index(){
        $ratings = Rating::selectRaw('AVG(availability) as availability, AVG(credibility) as credibility , AVG(attitude) as attitude')->first();
        return view('theme.admin.car.ratings',compact('ratings'));
    }

    public function create(){

    }
}
