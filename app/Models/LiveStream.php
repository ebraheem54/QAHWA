<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveStream extends Model
{

    protected $fillable = ['stream_url', 'post_id', 'starts_at'];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

}
