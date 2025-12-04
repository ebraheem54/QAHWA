<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class UserService
{

    protected $storageService;

    public function __construct(StorageService $storageService)
    {
        $this->storageService = $storageService;
    }


    public function getUserProfile()
    {
        $user = auth()->user();

        if (!$user) {
            return null;
        }

        if (!empty($user->profile_photo)) {
            $profilePhotoUrl = $this->storageService->url($user->profile_photo);
        }
        $userInfromation = [
            'id' => $user->id,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'email' => $user->email,
            'bio' => $user->bio,
            'birth' => $user->birth,
            'profile_photo' => $profilePhotoUrl ?? null,

        ];
        return $userInfromation;
    }


    /**
     * update user profiel
     *
     * @param array $data
     * @return user
     */
    public function updateUserProfile(array $data)
    {

        try {

            $user = auth()->user();

            if (!$user) {
                throw new RuntimeException('User not authenticated.');
            }

            if (isset($data['current_password']) && isset($data['new_password'])) {
                $updatePassword = $this->updatedPassword($data['current_password'], $data['new_password']);
            }

            if (isset($data['profile_photo']) && $data['profile_photo'] instanceof UploadedFile) {
                $profilePhotoPath = $this->updateProfilePhoto($data['profile_photo'], $user);
            }

            $user->update([
                'first_name' => $data['first_name'] ?? $user->first_name,
                'last_name' => $data['last_name'] ?? $user->last_name,
                'password' => $updatePassword ?? $user->password,
                'email' => $data['email'] ?? $user->email,
                'bio' => $data['bio'] ?? $user->bio,
                'birth' => $data['birth'] ?? $user->birth,
                'profile_photo' => $profilePhotoPath ?? $user->profile_photo,
            ]);

            return $user;
        } catch (RuntimeException $e) {

            if ($e->getMessage() === 'Current password is incorrect.') {

                Log::warning('Password update failed: ' . $e->getMessage());
                throw new RuntimeException('The current password you entered is incorrect.');
            }
            throw new RuntimeException('Failed to update profile, please try again.');

        } catch (Exception $e) {

            Log::error('Failed to update user profile: ' . $e->getMessage());
            throw new RuntimeException('An unexpected error occurred. Please try again.');
        }
    }

    /**
     *
     *updated password
     * @param [string] $current_password
     * @param [string] $NewPassword
     * @return void
     */
    private function updatedPassword($currentPassword, $newPassword)
    {
        $user = auth()->user();

        if (!Hash::check($currentPassword, $user->password)) {
            throw new RuntimeException('Current password is incorrect.');
        }

        return Hash::make($newPassword);
    }

    private function updateProfilePhoto(UploadedFile $file, User $user)
    {
        if ($user->profile_photo) {
            $this->storageService->delete($user->profile_photo);
        }

        return $this->storageService->storeUserImage($file, $user->id,'profilePhoto');
    }


    public function deleteUser($user)
    {
         try {

             if ($user->profile_photo) {

                $this->storageService->delete($user->profile_photo);
                $this->storageService->deleteDirectoryIfExists("users/{$user->id}");
             }
             $user->tokens()->delete();

             $user->delete();

            return true;

         }catch (Exception $e) {
            log::error('Failed to delete user: ' . $e->getMessage());
            throw new RuntimeException('Failed to delete user. Please try again.');
        }
    }
}
