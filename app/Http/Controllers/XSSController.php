<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class XSSController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index(){

        return 'Coming Soon';
    }

    public function atPay(){

        return view('user.atpay');
    }
    
}
