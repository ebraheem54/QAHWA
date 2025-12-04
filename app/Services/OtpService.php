<?php

namespace App\Services;

use App\Enums\OtpContext;
use App\Jobs\SendEmailOtpJob;
use App\Mail\EmailVerificationOtpMail;
use App\Mail\PasswordResetOtpMail;
use App\Mail\SendOtpMail;
use App\Model\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class OtpService
{

  /**
   * Send OTP code to user's email.
   *
   * @param array $data User registration data.
   * @param bool $isResend Whether it's a resend or initial registration.
   * @return string Success message.
   * @throws RuntimeException If sending fails or cooldown not expired.
   */
  public function sendOtp(array $data, OtpContext $context , bool $isResend = false)
  {
    $email = $data['email'];
    $otpCode = $this->generateOtpCode($data, $context);
    $username = $data['first_name'];

    try {
      
       $mailClass = $context == OtpContext::FORGET_PASSWORD 
           ? PasswordResetOtpMail::class
           : EmailVerificationOtpMail::class;
      
           SendEmailOtpJob::dispatch($email,$username,$otpCode,$mailClass);
       
      if ($isResend) {
        return "OTP has been resent. Please check your email.";
      }
      Log::warning("OTP verification failed", ['otp' => $otpCode, 'message' =>"hi from send otp method in class otpservice"]);
      return match($context) {
        OtpContext::REGISTER =>   "Registered successfully. Please complete the verification steps.",
        OtpContext::FORGET_PASSWORD => "OTP for password reset sent. Please check your email.",
      };
      
    } catch (RuntimeException $e) {
      Log::warning("OTP verification failed", ['otp' => $otpCode, 'message' => $e->getMessage()]);
      $this->ClearCache($email,$otpCode,$context);
      
      throw $e;
  
    } catch (Exception $e) {
      Log::error("Error sending OTP email", ['information about error' => $e->getmessage()]);
      $this->ClearCache($email,$otpCode,$context);
      throw new RuntimeException("Can't send OTP code.");
    }
  }


  public function generateOtpCode(array $data, OtpContext $otpContext)
  {

    $otpCode  = rand(100000, 999999);
    $email = $data['email'];
    $this->checkTimeToResned($email,$otpContext);

        //delete old code 
       $currentOtpKey = "current_otp_{$otpContext->value}_{$email}";
    if (cache::has($currentOtpKey)) {
      Cache::forget("current_otp_{$otpContext->value}_" . $email);
    }

    
      Cache::put("{$otpContext->value}_data_". $email, $data, now()->addMinutes(30));
      Cache::put("otp_{$otpContext->value}_" . $otpCode, $email, now()->addMinutes(10));
      Cache::put("otp_sent_{$otpContext->value}_" . $email, true, now()->addMinutes(10));
      Cache::put($currentOtpKey, $otpCode, now()->addMinute(10));
      Cache::put('time_can_resend_' . $email, true, 120);

    return $otpCode;
  }

  private function ClearCache($email,int $otpCode,OtpContext $otpContext)
  {
    
    Cache::forget("{$otpContext->value}_data_" . $email);
    Cache::forget("current_otp_{$otpContext->value}_{$email}");
    Cache::forget("otp_sent_{$otpContext->value}_{$email}");
    
    Cache::forget("otp_{$otpContext->value}_{$otpCode}");
  }  

  

  public function verifyOtp(int $otpCode,OtpContext $otpContext)
  {
   try{  
    
      $email = Cache::get("otp_{$otpContext->value}_" . $otpCode);
      if (!$email) {
        throw new RuntimeException('This otp is incorrect');
     }

     if($otpContext == OtpContext::FORGET_PASSWORD){
        Cache::put("verified_{$email}",true,now()->addMinute(20));
             $this->ClearCache($email,$otpCode,$otpContext);
          return "OTP has been verified successfully.";
     }
     
       $userData = Cache::get("{$otpContext->value}_data_" . $email);
       if(!$userData) {
        throw new RuntimeException('User data not found. Please Register again');
      }
        
      
       $this->ClearCache($email,$otpCode,$otpContext);
       return $userData;
    
      } catch (RuntimeException $e) {
      Log::warning("OTP verification failed", ['otp' => $otpCode, 'message' => $e->getMessage()]);
       $this->ClearCache($email,$otpCode,$otpContext);
      
      throw $e;
  
    }catch(Exception $meesage){
        log::error('error in otp service VerifyOtp function',[$meesage->getMessage()]);
              throw new RuntimeException("Can't verify account rerty agine");
   }
  }

  /**
   * Resend OTP to the given email.
   *
   * @param string $emai : User's email address.
   * @return string: Success message.
   * @throws RuntimeException If user data is missing or coo down not expired.
   */
  public function resendOtpCode(string $email,OtpContext $otpContext) 
  {
          
    $data = Cache::get("{$otpContext->value}_data_" . $email);

    if (!$data) {
      throw new RuntimeException('No email provided for resend operation ,Please register your data again');
    }

    $this->checkTimeToResned($email,$otpContext);

    return $this->sendOtp($data,$otpContext, true);
  }


  /**
   * Check if OTP cooldown has expired.
   * If a new OTP is passed, the previous one is removed.
   *
   * @param string $email User's email.
   * @param int|null $otp Optional new OTP to invalidate.
   * @throws RuntimeException If cooldown is still active.
   */ 
  private function checkTimeToResned(string $email, OtpContext $otpContext)
  {

    if (Cache::has("otp_sent_{$otpContext->value}_" . $email)) {
      $expiry = Cache::get('time_can_resend_' . $email);
        if($expiry){
        throw new RuntimeException("OTP already sent.  Please wait 2 minute and ");
      }
    }
  }

  
}