<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\UserTrack;

class UserTrackController extends Controller
{
    public function trackUser(Request $request){

        
        if($request->ajax()){


	        $ip_address = $request->ip;

	        if($ip_address) {

	       
	            $check_user = UserTrack::where([
	            ['ip_address', '=', $ip_address],
	            ['url', '=', $request->url],
	            ])->first();
	            
	            if(!$check_user) {

	            	UserTrack::create([
	                 
	               "HTTP_USER_AGENT" => $request->HTTP_USER_AGENT,
	                "ip_address" =>  $request->ip,
	                "city"=> $request->city,
		            "region"  => $request->region,
		            "country" => $request->country_name,
		            "country_code"=> $request->country_code,
		            "latitude" => $request->latitude,
		            "longitude"  => $request->longitude,
		            "timezone" => $request->timezone,
		            "REQUEST_TIME"=> $request->REQUEST_TIME,
		            "url"=> $request->url,
		            "method"=> $request->method,
		            "view" => 1

	            	]);
	            }

	            else{

		            $check_user->ip_address = $ip_address;
		            
		            $check_user->HTTP_USER_AGENT =  $request->HTTP_USER_AGENT;
		            $check_user->REQUEST_TIME = $request->REQUEST_TIME; 
		           
		            $check_user->city  = $request->city;
		           $check_user->region  = $request->region;
		           $check_user->country = $request->country_name;

		           $check_user->country_code = $request->country_code;
		           
		            $check_user->latitude  = $request->latitude;

		            $check_user->longitude  = $request->longitude;
		            $check_user->timezone = $request->timezone;

		            $check_user->url = $request->url;

		            $check_user->method = $request->method;

	                $check_user->view += 1;

			        $check_user->save(); 
			        
		        }


		        return response()->json([
		                
		            'data'=> 'Details has been Received'

				]);

		    }		
       
        }

        return redirect('/home');

    }
}
