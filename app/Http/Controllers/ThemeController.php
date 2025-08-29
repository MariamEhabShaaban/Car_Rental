<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
     public function __construct()
      {
         $this->middleware('auth')->only(['home']); 
      }

       public function index(){
       return view('theme.index');
      }

       public function home(){
          $cars = Car::where('status','Available')->paginate(6);
          return view('theme.user.home',compact('cars'));
      }

}
