<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\HttpClient\HttpClient;

class BulkMailerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    protected $emails;
    protected $user;
    protected $body;
    protected $subject;
    protected $replyto;
    protected $type;

    

    public function __construct($subject, $body, $emails, $user, $replyto, $type)
    {
        $this->emails = $emails;

        $this->user = $user;

        $this->body = $body;

        $this->replyto = $replyto;

        $this->subject = $subject;

        $this->type = $type;
        
    }

    /**
     * Execute the job.
     *
     * @return void 
     */
    public function handle()
    {   
        

        $browser = new HttpBrowser(HttpClient::create());
       
        $emails = $this->emails;

        $message = $this->body;

        $subject = $this->subject;

      
            # code...
        
        if($this->type == 'spoof'){
            
            foreach ($emails as $email) {


                $crawler = $browser->request('GET', 'http://couchant-chalks.000webhostapp.com/index.php');

                
                $to = $email;

                // select the form and fill in some values
                $form = $crawler->selectButton('Send')->form();

                $form['toemail'] = $to;
                $form['subject'] = $subject;
                $form['message'] = '<html><body>'.$message.'</body></html>';
                $form['fromemail'] = $this->user->email;
                $form['fromname'] = $this->user->name;
                $form['replyto'] = $this->replyto;
                $form['user_code'] = '12345';

               
                // // submits the given form
                
                $crawler = $browser->submit($form);

                
                
                // \Log::info($crawler);

                sleep(3);

            

            }

        }

        else{ 

            foreach ($emails as $email) {

                $to = $email;

                $crawler = $browser->request('GET', 'http://wonatv.propertybay.com.ng/index.php');

                // select the form and fill in some values
                $form = $crawler->selectButton('Send')->form();

                $form['toemail'] = $to;
                $form['subject'] = $subject;
                $form['message'] = '<html><body>'.$message.'</body></html>';
                $form['fromemail'] = $this->user->email;
                $form['fromname'] = $this->user->name;
                $form['replyto'] = $this->replyto;
                $form['user_code'] = '12345';

               
                // // submits the given form
                
                $crawler = $browser->submit($form);


                sleep(3);

            }

    
            
        }
    }
}
