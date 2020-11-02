<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\UserTrack;
use App\UserMail;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\HttpClient\HttpClient;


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


    public function open($rand, Request $request){

   
        $detail = UserMail::where('pixel', $rand)->first();
	    date_default_timezone_set("Africa/Lagos");

        $detail->ip_address = $request->ip(); 
        $detail->HTTP_USER_AGENT =  $request->server('HTTP_USER_AGENT');
        $detail->REQUEST_TIME = date("Y-m-d h:i:a"); 
        $detail->views += 1;



        $detail->save(); 


        $browser = new HttpBrowser(HttpClient::create());


      
        $message = '<p>Hello Prosper,</p><p>Your message has been viewed.</p><p>Details as below :</p><p>Browser: ';

        $message .= $detail->HTTP_USER_AGENT;

        $message .= '</p><p>Time: '; 

        $message .= $detail->REQUEST_TIME;

        $message .= '</p><p>Viewed: ';

        $message .= $detail->views;

       $message .= '</p><p>Ip address: ';

       $message .= $detail->ip_address;   

       $message .= '</p><p>@Roguedev<br></p>';

        $crawler = $browser->request('GET', 'http://wonatv.propertybay.com.ng/index.php');

        // select the form and fill in some values
        $form = $crawler->selectButton('Send')->form();

        $form['toemail'] = $detail->replyto;
        $form['subject'] = 'INFO';
        $form['message'] = '<html><body>'.$message.'</body></html>';
        $form['fromemail'] = 'hello@roguedev.ninja';
        $form['fromname'] = 'Roguedev';
        $form['replyto'] = 'developer@roguedev.ninja';
        $form['user_code'] = '12345';

        $crawler = $browser->submit($form);


        // Create a 1x1 ttransparent pixel and return it
        $pixel = sprintf('%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%c%', 71, 73, 70, 56, 57, 97, 1, 0, 1, 0, 128, 255, 0, 192, 192, 192, 0, 0, 0, 33, 249, 4, 1, 0, 0, 0, 0, 44, 0, 0, 0, 0, 1, 0, 1, 0, 0, 2, 2, 68, 1, 0, 59);
        $response = \Response::make($pixel, 200);
        $response->header('Content-type', 'image/gif');
        $response->header('Content-Length', 42);
        $response->header('Cache-Control', 'private, no-cache, no-cache=Set-Cookie, proxy-revalidate');
        $response->header('Expires', 'Wed, 11 Jan 2000 12:59:00 GMT');
        $response->header('Last-Modified', 'Wed, 11 Jan 2006 12:59:00 GMT');
        $response->header('Pragma', 'no-cache');

        
        return $response;
    }

}


