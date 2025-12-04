<?php

use App\Models\Chat;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int)$user->id === (int)$id;
});

Broadcast::channel('chat.{chatId}', function ($user, int   $chat) {
    
    $chat = Chat::find($chat);
    if (! $chat) {
        return false;
    }
    if ($chat->participants()->where('user_id', $user->id)->exists()) {
        return ['user_id' => $user->id, 'name' => $user->fullname];
    }
    return false;

},['guards' => ['sanctum']]);//you can test in postman to show data return from here



Broadcast::channel('call.{chatId}', function ($user, int   $chat) {
    
    return true;
},['guards' => ['sanctum']]);//you can test in postman to show data return from here

Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
}, ['guards' => ['sanctum']]);