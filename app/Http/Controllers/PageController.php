<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function welcome() 
    {
        return view('welcome');
    }   

    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }
}
