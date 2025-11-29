<?php

namespace App\Jobs;

use App\Mail\SalarySlipMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendSalaryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $slip;

    /**
     * Create a new job instance.
     */
    public function __construct($slip)
    {
        //
        $this->slip = $slip;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    { 
        $emailPerMinute =  (int) env('EMAILS_PER_MINUTE', 20);
        $delaySeconds = (int) floor(60 / max($emailPerMinute, 1));

          Mail::to($this->slip->email)->send(new SalarySlipMail($this->slip));
 
          if($delaySeconds > 0) {
              sleep($delaySeconds);
          }
    }
}
