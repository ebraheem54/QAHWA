<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{


    protected $fillable = ['url', 'post_id', 'thumbnail_url'];
    protected $appends = ['signed_url', 'signed_thumbnail'];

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

    public function getSignedUrlAttribute()
    {
        $url = $this->attributes['url'] ?? null;

        return $url
            ? Storage::disk('s3')->temporaryUrl($url, now()->addMinutes(60))
            : null;
    }

    public function getSignedThumbnailAttribute()
    {
        $thumbnail = $this->attributes['thumbnail_url'] ?? null;

        return $thumbnail
            ? Storage::disk('s3')->temporaryUrl($thumbnail, now()->addMinutes(60))
            : null;
    }
}
