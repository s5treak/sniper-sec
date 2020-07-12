<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Goutte\Client;
use Symfony\Component\HttpClient\HttpClient;
use App\Jobs\BulkMailerJob;
use App\Jobs\EmailExtractJob;
use Auth;
use App\EmailExtract;
use Illuminate\Support\Facades\DB;
use Validator;

class EmailExtractorController extends Controller
{   
    protected $newArr = [];
    
    public function __construct(){

        $this->middleware('auth');
    }
    
    public function extractPage(){

        // $rawurl = "http://asdf.sadf.abc.com/adsfkjl/adfs/adfs.html";

        // $url = parse_url($rawurl);

        // dd($this->extractEmail('prosper kalu i am okwudiri edward[at]prosper.com chukwu.havard@ighub.com.ng prosper@kalu.com oowk@gmail.com sheikhammed@gmail.com intergraphresourcesltd02@gmail.com, chuks, chima@snipersec.roguedev.ninja.fire'));
        
      
        // $details = DB::table('email_extracts')->select('emails', 'url')->latest()->get();


       // $users = $query->addSelect('url')->get();
        
        
       

        return view('user.email-extract');

        
        //dd($url['host']);
    }

    public function fetchEmails(Request $request){
        

        if($request->ajax()){
            $details = EmailExtract::where('user_id', Auth::user()->id)->select('emails', 'url')->latest()->get();

            // $details = DB::table('email_extracts')->where('user_id', Auth::user()->id)->select('emails', 'url')->latest()->get();

            
            $status = count($details) >  0 ? 200 : 400;
            
            return response()->json([
               
                'message' => count($details) > 0 ? $details : 'No details are available'

            ],$status);

        }

        return redirect('/home');

        // dd($request->header(string));
        
    }
    public function extract(Request $request){
        

        $validator = Validator::make($request->all(), [
          
          'url' => 'required:url',
          'host' => 'required'

        ]);

        if($validator->fails()){

            return response()->json([
            
               'type' => 'error',

               'message'=> $validator->messages()->all()

            ]);
        }

        $url = $request->url;

        $host = $request->host;


        $client = new Client(HttpClient::create(['timeout' => 60]));
        
        $crawler = $client->request('GET', $url);

        $id = Auth::user()->id;
        
        $all_links = [];

        $links = $crawler->filter('a')->links();

       
        foreach ($links as $link) {

            $all_links[] = $link->getURI();

        }

        $all_links = array_unique($all_links);

        foreach($all_links as $lk){

            $parseURL = parse_url($lk);

            //if link host = $host selected all links and dispatch job
             
           
            //dd($link->getURI());
            

           
            if(isset($parseURL['host'])){
                
               
                if($parseURL['host'] == $host || $parseURL['host'] == 'www.'.$host && isset($parseURL['path']) && $parseURL['path'] !== '#'){

                    $emailextractJob = (new EmailExtractJob($host, $lk, $id));

                    dispatch($emailextractJob)->onConnection('database');

                    $this->newArr[] = $parseURL;
            

                }
        
            }

            
        }

           
         
        return response()->json([
            
            'type' => 'success',
            'message' => ["Extracting ....."],
            'data'=> $this->newArr
        ]);

    }

    public function extractEmail($str){

        $regexp = '/([a-z0-9_\.\-])+(\@|\[at\])+(([a-z0-9\-])+\.)+([a-z0-9]{2,6})+/i';

        preg_match_all($regexp, $str, $m);
    
        return isset($m[0]) ? $m[0] : array();
    }

    public function delete(){
         
        $extracts = EmailExtract::where('user_id', Auth::user()->id)->get();
        
        if(!is_null($extracts)){

            foreach ($extracts as $extract) {
                # code...

                $extract->delete();

            }

         }

        // \Session::flash('success','Account Settings has been Updated');

        return redirect()->back()->with('status', "Details Has been deleted");


    }

    
}
