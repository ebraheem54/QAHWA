<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Enums\OtpContext;
use App\Http\Controllers\Controller;
use App\Services\ApiResponseService;
use App\Services\AuthService;
use App\Services\OtpService;
use Exception;
use Illuminate\Http\Request;
use RuntimeException;

class  EmailVerificationController extends Controller
{
        protected $authService, $apiResponseService, $otpService;

    public function __construct(AuthService $authService, ApiResponseService $apiResponceService, OtpService $otpService)
    {
        $this->authService = $authService;
        $this->apiResponseService = $apiResponceService;
        $this->otpService = $otpService;
    }


     public function verifyOtp(Request $request)
      {
        $validated = $request->validate(['otp_code' => 'required|numeric|digits:6']);

        try {
            $data = $this->otpService->verifyOtp($validated['otp_code'],otpContext::REGISTER);
            $user = $this->authService->completeRegistration($data);
            
            return $this->apiResponseService::success($user, 'OTP verified and user created successfully.', 201);
        
        }catch(RuntimeException $message){
                return $this->apiResponseService::error($message->getMessage(),null,400);
        }catch(Exception $e){
     
              return $this->apiResponseService::error('An error occurred during verification',null,500); }
        }
        
       
        public function resend(Request $requset)
        {            
            try{    
                 $validatedEmail= $requset->validate(['email' => 'required|email']);
                 $responseResnd  = $this->otpService->resendOtpCode($validatedEmail['email'],OtpContext::REGISTER);
                return $this->apiResponseService->success(null ,$responseResnd,200);
            
            }catch(RuntimeException $message){
                return $this->apiResponseService->error($message->getMessage(),null,400);
            
            }catch(Exception $e){
                return $this->apiResponseService->error('Unexpected error occurred',null,500);
            }
        }
} 