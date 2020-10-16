<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\BulkMailerJob;
use App\User;
use App\UserMail;
use Auth;
use Illuminate\Support\Str;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\HttpClient\HttpClient;

class DashboardController extends Controller
{  
    public function __construct(){

        $this->middleware('auth');
    }
    
    public function bulkMailerPage(){

        return view('user.bulkmailer');
    }

    
    public function sendBulkMail(Request $request){
        
       

        $noticeRule = request()->validate([
            
            'subject' => 'string|max:191',
            'emails' => 'required|string',
            'body' => 'required|string|min:10|max:100000',
            'replyto'=> 'required|string',
            
        ]);
    
    
        $body = $this->toHtml(request()->body);
    
    
   
        // foreach ($emails as $value) {   


        //     if(filter_var($value,FILTER_VALIDATE_EMAIL)){


        //         $emails = explode(',', $request->email);
                    

        //         $emailJob = (new BulkMailerJob($subject, $body, $emails, $user));

        //         dispatch($emailJob);
                

        //     }
        // }

        $emails = is_array($request->emails) == 1 ? $request->emails : explode(",",$request->emais);

        $pixel = is_null($request->is_track) || $request->is_track !== '1' ? null : uniqid(28);

        $body = !is_null($request->is_track) && $request->is_track == '1' ? $this->injectTrackingPixel($body, $pixel) : $body;
        
       
        $subject = $request->subject;

        $replyto = $request->replyto;

        $newMail = UserMail::create([
        
          'fromName' => Auth::user()->name,
          'fromEmail' => Auth::user()->email,
          'emails'=> $emails,
          'subject'=> is_null($request->subject) ? " " : $request->subject,
          'is_track'=> !is_null($request->is_track) && $request->is_track == '1' ? 1 : 0,
          'user_id' => Auth::user()->id,
          'pixel' => $pixel,
          'body'=> $body,
          'type'=> 'bulk',
          'replyto' => is_null($request->replyto) ? Auth::user()->email : $request->replyto 

        ]);



        $user = (object) array(

            'name'=> $newMail->fromName,
            'email'=> $newMail->fromEmail
            
        );

        

        $emailJob = (new BulkMailerJob($subject, $body, $emails, $user, $replyto, $newMail->type));

        dispatch($emailJob)->onConnection('database');

        return redirect()->back()->with('status', 'Your Email has been Dispatched');

    }

    public function spoofMailerPage(){

        return view('user.spoofmailer');
    }


    public function sendspoofMail(Request $request){


        $noticeRule = request()->validate([
            
            'subject' => 'string|max:191',
            'emails' => 'required',
            'body' => 'required|string|min:10|max:100000',
            'replyto'=> 'required|string',
            'fromName' => 'required|string',
            'fromEmail'=> 'required|string'
        ]);



        $user = (object) array(

            'name'=> is_null($request->fromName) ? Auth::user()->fromName : $request->fromName,
            'email'=>  is_null($request->fromEmail) ? Auth::user()->email : $request->fromEmail,
            
        );

        $body = $this->toHtml(request()->body);   
         
        $subject = $request->subject;

        $replyto = $request->replyto;

        $emails = is_array($request->emails) == 1 ? $request->emails : explode(",",$request->emails);

        $pixel = is_null($request->is_track) || $request->is_track !== '1' ? null : uniqid(28);

        $body = !is_null($request->is_track) && $request->is_track == '1' ? $this->injectTrackingPixel($body, $pixel) : $body;
        
                
        $newMail = UserMail::create([

            'fromName' => is_null($request->fromName) ? Auth::user()->name : $request->fromName,
            'fromEmail' => is_null($request->fromEmail) ? Auth::user()->email : $request->fromEmail,
            'emails'=> $emails,
            'is_track'=> !is_null($request->is_track) && $request->is_track == '1' ? 1 : 0,
            'pixel' => $pixel,
            'subject'=> is_null($request->subject) ? " " : $request->subject,
            'user_id' => Auth::user()->id,
            'body'=> $body,
            'type'=> 'spoof',
            'replyto' => is_null($request->replyto) ? Auth::user()->email : $request->replyto 


        ]);


        $user = (object) array(

            'name'=> $newMail->fromName,
            'email'=> $newMail->fromEmail
            
        );

   

        $emailJob = (new BulkMailerJob($subject, $body, $emails, $user, $replyto, $newMail->type));

        dispatch($emailJob)->onConnection('database');
        
        return redirect()->back()->with('status', 'Your Email has been Dispatched');

    }

    public function spoofCallerPage(){

        return 123;
    }

    public function cookiePage(){

        return 'Coming Soon';
    }


    public function toHtml($body){

        $dom = new \DomDocument();
        // $dom->loadHtml($body, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
         $dom->loadHtml( mb_convert_encoding($body, 'HTML-ENTITIES', "UTF-8"), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $images = $dom->getElementsByTagName('img');

        // foreach <img> in the submited message
        foreach($images as $img){
            $src = $img->getAttribute('src');
            
            // if the img source is 'data-url'
            if(preg_match('/data:image/', $src)){                
                // get the mimetype
                preg_match('/data:image\/(?<mime>.*?)\;/', $src, $groups);
                $mimetype = $groups['mime'];                
                // Generating a random filename
                $filename = uniqid();
                $filepath = "/pictures/$filename.$mimetype";    
                // @see http://image.intervention.io/api/
                $image = Image::make($src)
                  // resize if required
                  /* ->resize(300, 200) */
                  ->encode($mimetype, 100)  // encode file to the specified mimetype
                  ->save(public_path($filepath));                
                $new_src = asset($filepath);
                $img->removeAttribute('src');
                $img->setAttribute('src', $new_src);
            } // <!--endif
        } // <!

        return $dom->saveHTML();
    }


    protected function injectTrackingPixel($html, $hash)
    {
        // Append the tracking url
        $tracking_pixel = '<img border=0 width=1 alt="" height=1 src="'.route('mailTracker', [$hash]).'" />';

        $linebreak = app(Str::class)->random(32);
        $html = str_replace("\n", $linebreak, $html);

        if (preg_match("/^(.*<body[^>]*>)(.*)$/", $html, $matches)) {
            $html = $matches[1].$matches[2].$tracking_pixel;
        } else {
            $html = $html . $tracking_pixel;
        }
        $html = str_replace($linebreak, "\n", $html);

        return $html;
    }
    
   
}
