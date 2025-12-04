<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Requests\UserRequest;
use App\Http\Resources\PostResource;
use App\Http\Resources\UserResource;
use App\Models\Post;
use App\Models\User;
use App\Services\ApiResponseService;
use App\Services\UserService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use RuntimeException;

    class UserController
{

    protected $userService, $apiResponseService;

    public function __construct(UserService $userService, ApiResponseService $apiResponseService)
    {
        $this->userService = $userService;
        $this->apiResponseService = $apiResponseService;
    }

    public function show()
    {
        $profile = $this->userService->getUserProfile();

        if (!$profile) {
            return ApiResponseService::error('User not found', 404);
        }

        return $this->apiResponseService->success($profile, 'User profile fetched successfully', 200);
    }

    public function showWithoutAuth(User $user)
    {
        return response()->json(new UserResource($user));
    }

    public function uploads(User $user)
    {
        $uploads = Post::where('user_id', $user->id)->with('video', 'podcast', 'liveStream')->paginate(8);
        return  PostResource::collection($uploads);
    }


    public function update(UserRequest $request)
    {
        $validated = $request->validated();

        try {

            $updatedUserData = $this->userService->updateUserProfile($validated);

            return $this->apiResponseService->success(
                $updatedUserData,
                'Profile updated successfully',
                200);

        } catch (RuntimeException $e) {

            if ($e->getMessage() === 'The current password is incorrect.') {
                return $this->apiResponseService->error(
                    $e->getMessage(),
                    null,
                    422
                );
            }

            return $this->apiResponseService->error(
                'Please try again.',
                $e->getMessage(),
                400
            );

        } catch (Exception $e) {

            Log::error('Unexpected error: ' . $e->getMessage());

            return $this->apiResponseService->error(
                'An unexpected error occurred. Please try again.',
                500
            );
        }
    }


    public function destroy()
    {
        $user = Auth::user();

        if (!$user) {
            return ApiResponseService::error('User not found', 404);
        }

        try {

            $this->userService->deleteUser($user);

            return ApiResponseService::success(null, 'User deleted successfully', 200);

        } catch (RuntimeException $e) {
            return ApiResponseService::error('Failed to delete user', $e->getMessage(), 400);

        } catch (Exception $e) {
            Log::error('Unexpected error: ' . $e->getMessage());
            return ApiResponseService::error('An unexpected error occurred.', null, 500);
        }
    }

}