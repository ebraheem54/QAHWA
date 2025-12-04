<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Requests\AuthRequest\ForgetPassword;
use App\Http\Requests\AuthRequest\LoginRequest;
use App\Http\Requests\AuthRequest\tpRequest;
use App\Http\Requests\AuthRequest\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\ApiResponseService;
use App\Services\AuthService;
use App\Services\OtpService;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AuthController
{

    protected $authService, $apiResponseService, $otpService;

    public function __construct(AuthService $authService, ApiResponseService $apiResponceService, OtpService $otpService)
    {
        $this->authService = $authService;
        $this->apiResponseService = $apiResponceService;
        $this->otpService = $otpService;
    }

    /**
     * first passwordstep in register function with static responce
     */

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        try {

            $messageSuccess = $this->authService->firstStepRegister($validated);
            return $this->apiResponseService->success(null, $messageSuccess, 200);
       
        } catch (RuntimeException $e) {
              log::error('erorr during register',[
                'message' => $e->getMessage(), 
            ]);

            return $this->apiResponseService->error(  $e->getMessage(),null, 400);
       
        } catch (Exception $e) {

            Log::error('Error in AuthService', ['message' => $e->getMessage()]);
            return $this->apiResponseService->error('Failed to register. Please try again.', 500);
        }
    }


   
    /**
     * login function with static responce
     */

    public function login(LoginRequest $request)
    {

        try {

            $user = $this->authService->login($request->validated());


            $data = new UserResource($user['user']);
            $response['user'] = $data->toArray(request()); // Convert resource to array
            $response['token'] = $user['token'];
            return $this->apiResponseService->success($response, 'login successfully', 200);
        } catch (ValidationException  $e) {

            Log::error('Error during login', [
                'email' => $request->input('email'),
                'message' => $e->getMessage(), 
            ]);

            return $this->apiResponseService->error('please try again', $e->getMessage(), 401);
        } catch (Exception $e) {
            Log::error('Unexpected error during login', [
                'message' => $e->getMessage(),
            ]);

            return $this->apiResponseService->error('An error occurred. Please try again later.', [], 500);
        }
    }

    public function logout(Request $request)
    {
        try {

            $message = $this->authService->logout($request);

            return ApiResponseService::success(null, $message, 200);
        } catch (AuthenticationException $e) {
            return ApiResponseService::error($e->getMessage(), null, 401);
        } catch (Exception $e) {

            Log::error('Something went wrong during logout', [
                'error_message' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString(),
            ]);

            return ApiResponseService::error('An unexpected error occurred. Please try again.', 500);
        }
        
    }


}