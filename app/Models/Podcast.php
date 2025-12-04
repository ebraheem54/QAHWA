<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage; 
class Podcast extends Model
{
    protected $fillable = ['audio_url', 'post_id','image_url','detailed_description'];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'post_id', 'post_id');
    }

    public function reactions()
    {
        return $this->hasMany(Reaction::class, 'reactable_id', 'post_id')
            ->where('reactable_type', 'App\Models\Post');
    }

    public function getSignedAudioUrlAttribute()
    {
        $url = $this->attributes['audio_url'] ?? null;
        return $url
            ? Storage::disk('s3')->temporaryUrl($url, now()->addMinutes(60))
            : null;
    }

    public function getSignedImageUrlAttribute()
    {
        $url = $this->attributes['image_url'] ?? null;

        return $url
            ? Storage::disk('s3')->temporaryUrl($url, now()->addMinutes(60))
            : null;
    }


}