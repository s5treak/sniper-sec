<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PhishController extends Controller
{
    public function mozilla(){

    	return view('mozilla');
    }

    public function chrome(){

    	return view('chrome');
    }
}
