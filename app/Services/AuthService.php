<?php

namespace App\Services;

use App\Enums\OtpContext;
use App\Models\User;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Services\OtpService;

use RuntimeException;


class AuthService
{

    protected $storageService;
    protected $otpService;

    public function __construct(StorageService $storageService,OtpService $otpService)
    {
        $this->storageService = $storageService;
          $this->otpService = $otpService;

    }
    /**
     * send otp code after user add data without insert in database
     *
     * @param array $data validated From RegisterRequest
     * @return void
     */
    public function firstStepRegister(array $data)
    {       
        
           $sendOtpStatus = $this->otpService->sendOtp($data,OtpContext::REGISTER,false);
            if(!$sendOtpStatus) {
                throw new RuntimeException('User creation failed.');
            }
            
            return $sendOtpStatus;
    
        }

    /**
    * last step register user in database after verify otp code     *
     * @param array $data
     * @return $user and  token
     */
     public function completeRegistration(array $data)
      {
         DB::beginTransaction();
           try {
                $user = $this->CreateUser($data);   
                if (!$user) {
                  throw new RuntimeException('User creation failed.');
                }

                $user->email_verified_at =now();
                $user->save();
                DB::commit();   
                
               $token = $user->createToken('access_token')->plainTextToken;

           return ['user' => $user, 'access_token' => $token];

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Exception in AuthService', ['error' => $e->getMessage()]);
            throw new Exception('Registration failed, please try again.');
      
        } 
    }

    private function CreateUser(array $data)
    {


        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'birth' => $data['birth'] ,
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'profile_photo' => $data['profile_photo'] ?? null,
            'bio' => $data['bio'] ?? null,
        ]);


        return $user;
    }

    /**
     * Upload profile photo and return path
     *
     * @param UploadedFile $file
     * @return string
     */
    private function uploadProfilePhoto(UploadedFile $file, $userId): string
    {
        return $this->storageService->storeUserImage($file, $userId,'profilePhoto');
    }


    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            throw ValidationException::withMessages(['error' => 'Invalid credentials.']);

         }

        if (!Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['error' => 'Invalid credentials.']);
         }


        $user->tokens->each(function ($token) {
            $token->delete();
        });

        $token = $user->createToken('access_token')->plainTextToken;

        return [
            'token' => $token,
            'user' => $user
        ];


    }


    public function logout($request)
    {
        $user = $request->user();

        if (!$user) {
            throw new AuthenticationException('User not authenticated.');
        }

        $user->tokens()->delete();

        return 'You have been logged out successfully.';


    }

   
}