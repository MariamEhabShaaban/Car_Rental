<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class AdminController extends Controller
{


  

    public function panel(){
        $cars = count(Car::get());
        return view('theme.admin.panel',compact('cars'));
    }

   
}
