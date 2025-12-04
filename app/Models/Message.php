<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{


    protected $fillable = [
        'reply_to',
        'chat_id',
        'sender_id',
        'message_type',
        'content',
        'is_forwarded',
        'file_path',
        'original_name',
        'size',
        'mime_type',
        
    ];


    public function replyTo()
    {
        return $this->belongsTo(Message::class, 'reply_to');
    }

    public function replies()
    {
        return $this->hasMany(Message::class, 'reply_to');
    }


    public function messages()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class);
    }

    public function deletedBy(){
        return $this->belongsToMany(User::class,'message_user_delete')
        ->withTimestamps(); 
    }
}