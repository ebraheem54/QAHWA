<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = ['name', 'created_by', 'type','description','group_photo'];


  public function participants()
  {
      return $this->belongsToMany(User::class, 'chat_participants')
          ->withPivot(['is_admin', 'joined_at'])
          ->withTimestamps();
  }


    public function messages()  
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage()
{
    return $this->hasOne(Message::class)->latestOfMany();
}

 

   
}