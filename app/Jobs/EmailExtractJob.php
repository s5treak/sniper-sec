<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Goutte\Client;
use Symfony\Component\HttpClient\HttpClient;
use Log;
use App\EmailExtract;

class EmailExtractJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $host;

    private $url;

    private $id;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($host, $url, $id)
    {
        $this->host = $host;

        $this->url = $url;

        $this->id = $id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        
        $client = new Client(HttpClient::create(['timeout' => 60]));
        
        $crawler = $client->request('GET', $this->url);

       
      
        $extracted = $this->extractEmail($crawler->filter('body')->text());

        Log::info($extracted);

        $emailExt = EmailExtract::create([

           'user_id'=> $this->id,
           'emails' => $extracted,
           'url' => $this->url,
           'message' => count($extracted) > 0 ? 'Emails are Available' : "No email is available"
        ]);

        
        Log::info($emailExt->message);
    }

    public function extractEmail($str){

        $regexp = '/([a-z0-9_\.\-])+(\@|\[at\])+(([a-z0-9\-])+\.)+([a-z0-9]{2,6})+/i';

        preg_match_all($regexp, $str, $m);
    
        return isset($m[0]) ? $m[0] : array();
    }
}
