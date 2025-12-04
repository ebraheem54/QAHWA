<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use App\Services\ApiResponseService;
use App\Services\FollowServices;
use Illuminate\Http\JsonResponse;
use Exception;
use App\Models\User;

use function Pest\Laravel\json;

class FollowController extends Controller
{
    protected FollowServices $followService;
    protected ApiResponseService $apiResponse;

    public function __construct(FollowServices $followService, ApiResponseService $apiResponse)
    {
        $this->followService = $followService;
        $this->apiResponse = $apiResponse;
    }

    public function handleFollow(string $accountId): JsonResponse
    {
        return $this->handleRequest(function () use ($accountId) {
            $result = $this->followService->handleFollow($accountId);

            if (!$result) {
                return $this->apiResponse->error('Something went wrong', 400);
            }

            return $this->apiResponse->success($result, 'handeled request successfully', 200);
        });
    }

    public function getFollowers($accountId = null): JsonResponse
{
    return $this->handleRequest(function () use ($accountId) {
        $user = $accountId 
            ? User::find($accountId)
            : auth()->user();

        if (!$user) {
            return $this->apiResponse->error('User not found', 404);
        }

        $followers = $this->followService->getFollowers($user->id);

        if (!$followers) {
            return $this->apiResponse->success(true, 'No followers', 200);
        }

        return $this->apiResponse->success($followers, 'Followers list', 200);
    });
}
    public function getFollowing($accountId = null): JsonResponse
    {
        return $this->handleRequest(function () use ($accountId){
             $user = $accountId 
            ? User::find($accountId)
            : auth()->user();

        if (!$user) {
            return $this->apiResponse->error('User not found', 404);
        }

        $followed = $this->followService->getFollowing($user->id);

            if (!$followed ) {
                return $this->apiResponse->success(true, 'Not following anyone', 200);
            }

            return $this->apiResponse->success($followed, 'Followed accounts list', 200);
        });
    }

    public function isMutualFollow(string $accountId): JsonResponse
    {
        return $this->handleRequest(function () use ($accountId) {
            $areFollowing = $this->followService->isMutualFollow($accountId);
            
            $message = $areFollowing
                ? 'Mutualy followed '
                : 'Not Mutually followed';

            return $this->apiResponse->success($areFollowing, $message, 200);
        });
    }   


    // friend -> mutual follow

    public function getMutualFollows(): JsonResponse
    {
        return $this->handleRequest(function () {
            $friends = $this->followService->getMutualFollows();

            if (!$friends ) {
                return $this->apiResponse->success(true, 'There are no mutual follows on this account', 200);
            }

            return $this->apiResponse->success($friends, 'Mutual follows list', 200);
        });
    }

    public function removeFollower(string $followerId): JsonResponse
    {
        return $this->handleRequest(function () use ($followerId) {
            $removed = $this->followService->removeFollower($followerId);

            if ($removed) {
                return $this->apiResponse->success($removed, 'Account removed from followers list', 200);
            }

            return $this->apiResponse->error('No account found to remove from followers list', 400);
        });
    }

    public function checkFollow(string $accountId)
    {
         return $this->handleRequest(function () use ($accountId){
             $user = $accountId 
            ? User::find($accountId)
            : auth()->user();

        if (!$user) {
            return $this->apiResponse->error('User not found', 404);
        }
        $check = $this->followService->checkFollows($user->id);

        if($check)
        {
            //return response()->json([true]);
            return $this->apiResponse->success(true,'you follow this account',200);
        }
        return $this->apiResponse->success(false,'you do not follow this account',200);
        });
    }

    /**
     * Wrapper to handle try-catch for controller methods.
     */
    protected function handleRequest(callable $callback): JsonResponse
    {
        try {
            return $callback();
        } catch (Exception $e) {
            // You can also log the exception here if needed
            return $this->apiResponse->error('Something went wrong', 500);
        }
    }
}