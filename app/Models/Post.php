<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'postable_id',
        'postable_type',
        'type',
        'description',
        'title',
        'duration'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function video()
    {
        return $this->hasOne(Video::class);
    }

    public function podcast()
    {
        return $this->hasOne(Podcast::class);
    }


    public function liveStream()
    {
        return $this->hasOne(LiveStream::class);
    }

    public function comment()
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions()
    {
        return $this->morphMany(Reaction::class, 'reactable');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function plays()
    {
        return $this->hasMany(PostPlay::class);
    }

    public function players()
{
 
    return $this->belongsToMany(User::class, 'post_plays', 'post_id', 'user_id')
                ->withTimestamps();
}
}
