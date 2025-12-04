<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Enums\OtpContext;
use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPassword\NewPasswordRequest;
use App\Http\Requests\ResetPassword\ResendOtpRequest;
use App\Http\Requests\ResetPassword\ResetPasswordRequest;
use App\Http\Requests\ResetPassword\verifyPasswordResetOtpRequest;
use App\Services\ApiResponseService;
use App\Services\OtpService;
use App\Services\ResetPasswordService;
use Exception;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ResetPasswordController   extends Controller
{
      protected $resetPasswordService, $apiResponseService, $otpService;

    public function __construct(ResetPasswordService $resetPasswordService, ApiResponseService $apiResponceService, OtpService $otpService)
    {
        $this->resetPasswordService = $resetPasswordService;
        $this->apiResponseService = $apiResponceService;
        $this->otpService = $otpService;
    }

    public function requestOtp(ResetPasswordRequest $requset ){
     
        try{  
      
         $validated = $requset->validated();
         $SuccessResponse =  $this->resetPasswordService->sendPasswordResetOtp($validated['email']);
   
        return $this->apiResponseService->success(null,$SuccessResponse,200);
   
        }catch(RuntimeException $e){
        return $this->apiResponseService->error($e->getMessage(),null,400); 

       }catch(Exception $r){
            Log::error('Exception', ['message' => $r->getMessage()]);
            return $this->apiResponseService->error('Something went wrong', null, 500);
       }
    
    }
    
    public function verifyOtp(verifyPasswordResetOtpRequest $request){
       
        $validated = $request->validated();
        try{
               $responseMessage =  $this->resetPasswordService->verifyPasswordResetOtp($validated['otp_code']);
                return $this->apiResponseService->success(null,$responseMessage,200);
            }catch(RuntimeException $e){
                return $this->apiResponseService->error($e->getMessage(),null,400);
            }catch(Exception $e){
                return $this->apiResponseService->error('error during verify',null,500);
            }
    }

    public function resetPassword(NewPasswordRequest $request){
         $validated = $request->validated();
     
         try{ 
              $arrayResponse = $this->resetPasswordService->resetNewPassword($validated);         
             return $this->apiResponseService->success($arrayResponse,'Password reset successfully.',200);
          }catch(RuntimeException $e){
            Log::error('Reset password failed', ['error' => $e->getMessage(), 'line' => $e->getLine()]);
           return $this->apiResponseService->error($e->getMessage(),null,400);
         }

    }

    public function resendOtp(ResendOtpRequest $request){
       try{
        $validated = $request->validated();
         $responseResnd  = $this->otpService->resendOtpCode($validated['email'],OtpContext::FORGET_PASSWORD);
           return $this->apiResponseService->success(null ,$responseResnd,200);
       
       }catch(RuntimeException $message){
           return $this->apiResponseService->error($message->getMessage(),null,400);
       
       }catch(Exception $e){
           return $this->apiResponseService->error('Unexpected error occurred',null,500);
        }
    }
}     