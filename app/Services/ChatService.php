<?php
namespace App\Services;

use App\Events\GroupCreated;
use App\Events\MemberLeft;
use App\Events\MemberPromoted;
use App\Events\ParticipantAdded;
use App\Events\ParticipantRemoved;
use App\Http\Resources\ChatResource;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ChatService
{
  /**
   * Start or fetch an existing private chat between two users.
   */
  public function startPrivateChat(User $sender, User $receiver): Chat
  {
    // Check if a private chat already exists
    $existing = Chat::where('type', 'private')
      ->whereHas('participants', fn($q) => $q->where('user_id', $sender->id))
      ->whereHas('participants', fn($q) => $q->where('user_id', $receiver->id))
      ->withCount('participants')
      ->get()
      ->filter(fn($chat) => $chat->participants_count === 2)
      ->first();

    if ($existing) {
      return $existing->load('participants');
    }

    // Create new private chat
    $chat = Chat::create([
      'type' => 'private',
      'created_by' => null,
      'name' => null,
    ]);

    $chat->participants()->attach([$sender->id, $receiver->id]);

    return $chat->load('participants');
  }


  /**
   * Create a group chat and attach participants.
   */
  public function startGroupChat(User $creator, array $userIds, array $data): Chat
  {
    $chat = $this->createGroupChat($creator, $data);

    $this->attachParticipants($chat, $creator, $userIds);

    $chat = Chat::with([
      'participants' => function ($q) {
        $q->select('users.id', 'first_name', 'last_name', 'profile_photo');
      }
    ])->withCount('participants')->find($chat->id);

    broadcast(new GroupCreated($chat))->toOthers();
    return $chat;
  }

  private function attachParticipants(Chat $chat, User $creator, array $userIds): void
  {
    $participants = array_unique(array_merge([$creator->id], $userIds));
    $pivotData = [];

    foreach ($participants as $userId) {
      $pivotData[$userId] = [
        'is_admin' => $userId === $creator->id,
        'joined_at' => now()
      ];
    }
    $chat->participants()->attach($pivotData);
  }


  private function createGroupChat(User $creator, array $data): Chat
  {

    return  DB::transaction(function () use ($creator, $data) {
      return Chat::create([
        'type' => 'group',
        'name' => $data['name'],
        'created_by' => $creator->id,
       // 'description' => $data['description'],

      ]);
    });
  }

  /**
   * Remove a user from  chat group
   */
  public function removeMember(Chat $chat,  User $user)
  {

    $participant = $chat->participants()->where('user_id', $user->id)->first();

    if (!$participant) {
      throw new HttpException(404, 'User is not part of the chat.');
    }

      $chat->participants()->detach($user->id);
      $chat->load('participants');

      broadcast(new ParticipantRemoved($chat))->toOthers();

    return new ChatResource($chat);
  }


  /**
   * Add users to an existing group chat.
   */
  public function addParticipants(Chat $chat, array $userIds)
  {
    $chat->participants()->syncWithoutDetaching($userIds);
    $chat->load('participants');
    broadcast(new ParticipantAdded($chat))->toOthers();

    return new ChatResource($chat);
  }

  /**
   * leaveChat function
   *
   * @param Chat $chat
   * @param User $user
   * @return chat
   */
  public function leaveChat(Chat $chat, User $user)
  {

    $participant = $chat->participants()
      ->where('user_id', $user->id)
      ->first();

    $adminCount = $chat->participants()
      ->wherePivot('is_admin', true)
      ->count();

    if ($participant->pivot->is_admin && $adminCount  < 2) {
      throw new  HttpException(403, 'Admin cannot leave the group unless another admin is assigned.');
    }

    $chat->participants()->detach($user->id);
    $chat->load('participants');

     broadcast(new MemberLeft($chat))->toOthers();

    return new ChatResource($chat);
  }

  /**
   * update member to admin from the main admin
   *
   * @param Chat $chat
   * @param User $user
   * @return chat Resoures
   */
  public function promoteToAdmin(Chat $chat, User $user)
  {

    if (!$chat->participants()->where('user_id', $user->id)->exists()) {
      throw new HttpException(403, "User is not a participant in this chat.");
    }

    $chat->participants()->updateExistingPivot($user->id, [
      'is_admin' => 1
    ]);

    $chat->refresh()->load('participants');
        broadcast(new MemberPromoted($chat))->toOthers();

    return new ChatResource($chat);
  }
}