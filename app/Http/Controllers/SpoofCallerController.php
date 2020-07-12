<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SpoofCallerController extends Controller
{
    
    public function __construct(){

        $this->middleware('auth');
    }
    
    public function spoofCallerPage()
    {   
        return view('user.spoofcaller');
        
    }
}
