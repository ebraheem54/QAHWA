<?php
namespace App\Services;

use App\Enums\OtpContext;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use RuntimeException;


/**
 * Service for handling the password reset process:
 * - Step 1: Send OTP to user's email.
 * - Step 2: Verify OTP.
 * - Step 3: Reset password and issue new token.
 */
Class ResetPasswordService{

    protected $otpService;
    
    public function __construct(OtpService $otpService){
        $this->otpService = $otpService;
        
    }   

    /**
     * Send OTP code to user's email for password reset.
     *
     * @param string $email
     * @return string Success message
     */
    public function sendPasswordResetOtp($data){

        $email = $data;
        $user = User::where('email', $email)->first();
          Log::info('',['data'=>$email]);
       
     $sendOtpStatus = $this->otpService->sendOtp([
        'email'=>$email,
        'first_name' => $user->first_name], 
OtpContext::FORGET_PASSWORD ,false);
                  Log::info('',['data'=>$sendOtpStatus]);

       return  $sendOtpStatus; 

    }


    /**
     * Verify OTP code submitted by user.
     *
     * @param int $otpCode
     * @return string Verification status message
     */
    public function  verifyPasswordResetOtp(int $otpCode){
      $successOfVerifyOtp = $this->otpService->verifyOtp($otpCode,OtpContext::FORGET_PASSWORD);
      return $successOfVerifyOtp;
    }  

   

      /**
     * Finalize password reset and issue new auth token.
     *
     * @param array $data ['email' => string, 'password' => string]
     * @return array ['user' => User, 'token' => string]
     * @throws RuntimeException If update fails
     */
    public function  resetNewPassword(array $data){
     
      $email = $data['email'];
      $user = User::Where('email',$email)->firstOrfail();
      
      $user->password = Hash::make( $data['password']);
      if(!$user->save()){
           throw new RuntimeException('falid to reset password Please Try again');
      } 

       $token = $user->createToken('auth_token')->plainTextToken;
            Cache::forget("verified_{$email}");
        
           return [
              'user'=>$user,
              'token'=> $token 
           ];
      }   

    
}