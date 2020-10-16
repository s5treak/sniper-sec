<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use phpseclib\Crypt\RSA;
use RansomWare;
use Validator;

class VirusController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){

        return view('user.virus-payload');
    }

   


}
