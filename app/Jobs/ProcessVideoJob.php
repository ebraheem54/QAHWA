<?php

namespace App\Jobs;

use App\Models\Post;
use App\Models\Video;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected string $videoPath,
        protected Post $post
    )
    {
    }

    public function handle(): void
    {
    
        Log::info('Processing video job started', [
            'path' => $this->videoPath,
            'post_id' => $this->post->id
        ]);

        $video = Video::where('post_id', $this->post->id)->first();
        if (!$video) {
            Log::warning('Video not found for post', ['post_id' => $this->post->id]);
            return;
        }

        try {
            $durationResponse = Http::post('https://r7ma7ckd5tmzz2xhdq6fqkx3sm0nwpge.lambda-url.us-east-2.on.aws/', [
                'bucket' => 'qahweh',
                'key' => $this->videoPath,
            ]);

            if (!$durationResponse->successful()) {
                throw new \Exception('Duration API request failed: ' . $durationResponse->status());
            }

            $thumbnailResponse = Http::post('https://wcx4jmby7o5mmnqidaafio2ahy0kuszh.lambda-url.us-east-2.on.aws/', [
                'bucket' => 'qahweh',
                'key' => $this->videoPath,
            ]);

            if (!$thumbnailResponse->successful()) {
                throw new \Exception('Thumbnail API request failed: ' . $thumbnailResponse->status());
            }

            $this->post->update([
                'duration' => $durationResponse->json('duration') ?? 0,
            ]);
            $video->update([
                'thumbnail_url' => $thumbnailResponse->json('thumbnail_url'),
            ]);

            Log::info('Video processing completed successfully', [
                'post_id' => $this->post->id,
                'duration' => $durationResponse->json('duration'),
                'thumbnail_url' => $thumbnailResponse->json('thumbnail_url'),
            ]);

        } catch (\Throwable $e) {
            Log::error('Video processing failed', [
                'error' => $e->getMessage(),
                'post_id' => $this->post->id,
                'path' => $this->videoPath,
                'trace' => $e->getTraceAsString()
            ]);

            //  implement retry logic here
            // $this->fail($e);
        }
    }
}
