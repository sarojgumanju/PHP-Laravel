<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index(){
        return view('services.index');
    }

    public function create(){
        return view('services.create');
    }

    public function store(Request $req){
        // Handle service request form submission
        // Process the service request data and save it to the database
        toast("Your service request has been submitted successfully!","success");
        return $req;
    }
}
