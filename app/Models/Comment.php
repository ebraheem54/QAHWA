<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['description', 'post_id', 'user_id'];

    /**
     * relations betwen user and comment
     */
    public function user()
    {
        return $this->belongsTo(User::class);

    }

    public function post()
    {
        return $this->belongsTo(Post::class);

    }


    public function reactions()
    {
        return $this->morphMany(Reaction::class, 'reactable');
    }

    public function commentable(){
        return $this->morphTo();
    }
}
