<?php

namespace App\Services;

use App\Events\MessageDeletedForAll;
use App\Events\MessageDeletedForUser;
use App\Events\MessageSent;
use App\Events\MessageUpdated;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth as FacadesAuth;

use Illuminate\Support\Facades\Log;

/**
 * Class MessageService
 *
 * Handles all message-related operations within chats,
 * including sending, updating, deleting, and broadcasting events.
 *
 * @package App\Services
 */
class MessageService
{

    /**
     * Send a new message to a chat.
     * Handles text and media messages.
     *
     * @param array $data
     * @param int $chat_id
     * @return Message
     */
    public function sendMessage($data, int $chat_id)
    {
        $message = $this->createMessage($data, $chat_id);

        if (isset($data['file'])) {
            $fileInfo = $this->handleStoreFiles($data['file'], $data['message_type'], $chat_id);
            $this->updateMessageWithFile($message, $fileInfo);
            $message = $message->fresh();
        }
        $message->load('sender');

        broadcast(new MessageSent($message))->toOthers();
   
        return $message->load('sender');
    }


    /**
     * Create a new message in the database.
     *
     * @param array $data
     * @param int $chatId
     * @return Message
     */
    private function createMessage($data, int  $chatId)
    {
        //Log::info('message',['data'=>$data]);

        return Message::create([
            'chat_id' => $chatId,
            'sender_id' => FacadesAuth::id(),
            'content' => $data['content'],
            'message_type' => $data['message_type'] ?? 'text',
            'reply_to' => $data['reply_to'] ?? null,
            'is_forwarded' => $data['is_forwarded'] ?? false,
        ]);
    }


    /**
     * Update a message with file-related metadata.
     *
     * @param Message $message
     * @param array $fileInfo
     * @return void
     */
    private function updateMessageWithFile(Message $message, array $fileInfo): void
    {
        $message->update([
            'file_path' => $fileInfo['file_path'],
            'original_name' => $fileInfo['original_name'],
            'mime_type' => $fileInfo['mime_type'],
            'size' => $fileInfo['size']
        ]);
    }


    /**
     * Handle file storage for media messages.
     *
     * @param mixed $file
     * @param string $messageType
     * @param int $chat_id
     * @return array
     */
    private function handleStoreFiles($file, $messageType, $chat_id)
    {
        $storageService = new StorageService();
        $path = $messageType === 'image'
            ? $storageService->storeUserImage($file, FacadesAuth::id(), "chats/$chat_id/$messageType")
            : $storageService->storeMedia($file, "chats/{$chat_id}/{$messageType}", FacadesAuth::id());

        return [
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize()
        ];
    }


    /**
     * Soft delete a message for a single user.
     *
     * @param User $user
     * @param Chat $chat
     * @param Message $message
     * @return int
     */
    public function deleteMessageForUser(User $user, Chat $chat, Message $message)
    {
        $message->deletedBy()->syncWithoutDetaching($user->id);
        broadcast(new MessageDeletedForUser($message->id));
        return $message->id;
    }


    /**
     * Permanently delete a message for all participants.
     * Also removes any associated media files.
     *
     * @param Message $message
     * @param Chat $chat
     * @return array
     */
    public function deleteFromAllUser(Message $message, Chat $chat)
    {
        $messageId = $message->id;
        $filePath  = $message->file_path;

        $message->delete();

        if (!empty($filePath)) {
            $this->deleteFiles($filePath);
        }

        broadcast(new MessageDeletedForAll($messageId, $chat->id))->toOthers();

        return ['messageId' => $messageId];
    }

    /**
     * Delete a stored file from storage.
     *
     * @param string $file
     * @return void
     */
    private function deleteFiles($file)
    {
        $storageService = new StorageService();
        $storageService->delete($file);
    }

    /**
     * Update an existing message (text or media).
     *
     * @param array $data
     * @param Chat $chat
     * @param Message $message
     * @return Message
     */
    public function updateMessage(array $data, $chat, $message): Message
    {
        if (isset($data['file'])) {
            if ($message->file_path) {
                $this->deleteFiles($message->file_path);
            }
            $fileInfo = $this->handleStoreFiles($data['file'], $data['message_type'], $chat->id);
            $data = array_merge($data, $fileInfo);
        }

        $message->update($data);
        $message = $message->fresh()->load('sender');

        broadcast(new MessageUpdated($message))->toOthers();

        return $message;
    }



    public function markMessagesAsSeen(Chat $chat, User $user)
    {
     if (!$chat->participants->contains($user)) {
        throw new \Exception("Unauthorized");
    }

    // تحديث كل الرسائل الغير مقروءة
    $unseenMessages = $chat->messages()
        ->where('sender_id', '!=', $user->id) // لا تعتبر رسائلك
        ->where('is_seen', false)
        ->update(['is_seen' => true]);

   //  broadcast(new MessagesSeen($chat->id, $user->id))->toOthers();

    return $unseenMessages;
}

}