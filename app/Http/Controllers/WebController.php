<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    public function newPage(){
        return view('new');
    }

    public function contactPage(){
        return view('contact');
    }

    public function aboutPage(){
        return view('about');
    }

    public function servicesPage(){
        return view('services');
    }



}
