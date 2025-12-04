<?php

namespace App\Services;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FollowServices
{   
    public $chatService;
    public function __construct(ChatService $chatService)
    {
        $this->chatService = $chatService;   
    }
    
    public function handleFollow(int $accountId): bool
    {
        $userId = Auth::id();

        if ($accountId === $userId) return false;

        $follow = Follow::where('follower_id', $userId)
            ->where('followed_id', $accountId)
            ->first();

        if ($follow) return $this->removeFollow($follow);

        Follow::create([
            'follower_id' => $userId,
            'followed_id' => $accountId,
        ]);

        //check if mutual and create private chat  
        $isMutual = $this->isMutualFollow($accountId);
        if($isMutual){
            $sender = User::findOrfail($userId);
            $receiver = User::findOrfail($accountId) ;
           $this->chatService->startPrivateChat($sender,$receiver);
        }
        
        return true;
    }

    public function getFollowers(int $userId ): array|bool
    {
        
        $followersIds = Follow::where('followed_id', $userId)
        ->pluck('follower_id');

        if ($followersIds->isEmpty()) {
            return false;
        }

        return $this->getUsersByIds($followersIds->toArray());
    }

   /***/
    public function getFollowing(): array|bool
  {
    $userId = Auth::id();

    if (!$userId) {
        return false; 
    }

    $followingIds = Follow::where('follower_id', $userId)
        ->pluck('followed_id');

    if ($followingIds->isEmpty()) {
        return false;
    }

     return $this->getUsersByIds($followingIds->toArray());
}

    public function removeFollower(string $followerId): bool
    {
        $userId = Auth::id();

        $follow = Follow::where('follower_id', $followerId)
            ->where('followed_id', $userId)
            ->first();

        if (!$follow) {
            return false;
        }

        $this->removeFollow($follow);
        return true;
    }

    public function isMutualFollow(string $accountId): bool
    {
        $userId = Auth::id();

        $userFollow = Follow::where([
            ['follower_id', $userId],
            ['followed_id', $accountId],
        ])->first();

        if (!$userFollow) {
            return false;
        }

        $otherFollow = Follow::where([
            ['follower_id', $accountId],
            ['followed_id', $userId],
        ])->first();

        return (bool) $otherFollow;
    }

    public function getMutualFollows(): array
    {
        $userId = Auth::id();

        $followedIds = Follow::where('follower_id', $userId)
            ->pluck('followed_id');

        $mutuals = [];

        foreach ($followedIds as $followedId) {
            if ($this->isUserFollowingBack($followedId, $userId)) {
                $mutuals[] = $followedId;
            }
        }

        return $this->getUsersByIds($mutuals);
    }

    public function checkFollows(string $following_id)
    {
        $user_id=Auth::id();
        $check=Follow::where('follower_id',$user_id)
        ->where('followed_id',$following_id)
        ->first();
        if(!$check)
        {
            return false;
        }
        return true;
    }

    /** ========== Private Helpers ========== */

    private function isUserFollowingBack(string $followerId, string $followedId): bool
    {
        return Follow::where([
            ['follower_id', $followerId],
            ['followed_id', $followedId],
        ])->exists();
    }

    private function getUsersByIds(array $userIds): array
    {
        return User::whereIn('id', $userIds)
            ->get()
            ->map(function (User $user) {
                return [
                        'user_id' => $user->id,
                        'full_name' => $user->full_name,
                        'first_name'   => $user->first_name,
                        'last_name'    => $user->last_name,
                        'profile_photo' => $user->profile_photo,
                ];
            })->toArray();
    }

  

    private function removeFollow(Follow $follow): bool
    {
        return $follow->delete();
    }




    public function gitUser(array $user_id)
    {
        $account=[];
        foreach($user_id as $user)
        {
            $check=User::find($user);
            /*$account[$check->id .' first_name']=[
                $check->first_name,
            ];
            $account[$check->id .' last_name']=[
                $check->last_name,
            ];
            if($check->profile_photo!=null)
            {
                $account[$check->id . 'profile_photo']=[
                $check->profile_photo,
            ];
            }
            */

            if($check->profile_photo!=null)
            {
                $account[$check->id]=[
                'first_name '=>$check->first_name,
                'last_name '=>$check->last_name,
                'profile_photo '=>$check->profile_photo,
            ];
        }
            else {
            $account[$check->id]=[
                'first_name '=>$check->first_name,
                'last_name '=>$check->last_name,
                ];
            }
        }
        return $account;

    }
}

