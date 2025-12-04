<?php

namespace App\Jobs;

use App\Mail\EmailVerificationOtpMail;
use App\Mail\SendOtpMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendEmailOtpJob implements   ShouldQueue 
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected  string $username,$email,$otpCode,$mailClass;
    /**
     * Create a new job instance.
     */
    public function __construct(string  $email, string $username ,string $code,string $mailClass)
    {   
        $this->email = $email;
        $this->username = $username;
        $this->otpCode = $code; 
        $this->mailClass = $mailClass; 
        
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {   


      Log::info("Job data:", [
       'email' => $this->email,
      'username' => $this->username,
       'otpCode' => $this->otpCode,
       'mailClass' => $this->mailClass
    ]);

        try{

         $send= Mail::to($this->email)
            ->send(
       new $this->mailClass($this->otpCode,$this->username));

        }catch(\Exception $e){
         Log ::error('falid to send otp email'  . $e->getMessage()); 
        }
    }

}