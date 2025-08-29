<?php

namespace App\Http\Controllers;

use App\Mail\RentEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RentController extends Controller
{
    public function upload_id(){
        return view('theme.upload.id');
    }

        public function sendRentEmail()
    {
        $data = [
            'title' => 'Car Rental Confirmation',
            'body' => 'Confirm'
        ];

        Mail::to('mariamehab26122003@gmail.com')->send(new RentEmail($data));

        return to_route('theme.home');
    }
}
