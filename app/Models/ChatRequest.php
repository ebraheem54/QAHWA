<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChatRequest extends Model
{
    use HasFactory;

    protected $fillable = [
         'sender_id',
        'receiver_id',
         'status', // pending, accepted, rejected
    ];
 
     
      
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

     
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

 
}