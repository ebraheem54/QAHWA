<?php

namespace App\Services;

use DateTimeInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StorageService
{
    protected string $disk;

    public function __construct()
    {
        $this->disk = config('filesystems.default');
    }
    

       /**
    * Store a media file under a specific content folder for a given user.
    *
    * @param UploadedFile $file         The file to be stored.
    * @param string       $contentFolder The subfolder name inside the user's directory(e.g., 'videos', 'podcast').
    * @param string       $userId       The ID of the user.
    * @return string                    The path where the file was stored.
    */
    public function storeMedia(UploadedFile $file, string $contentFolder, string $userId): string
    {
        $folderPath = "users/{$userId}/{$contentFolder}";
        if(!$this->directoryExists($folderPath)){
            Storage::disk($this->disk)->makeDirectory($folderPath);
        }


        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($folderPath, $fileName, $this->disk);
    }
    
    
    /**
    * Store a user-related image (e.g., profile photo, cover photo) in a user-specific folder.
    *
    * @param UploadedFile $file   The image file to be stored.
    * @param string       $userId The ID of the user.
    * @param string|null  $type   The type of image (e.g., 'profile_photos', 'podcast photo'). Defaults to null.
    * @return string              The path where the image was stored.
    */
    public function storeUserImage(UploadedFile $file, string $userId, ?string $type ): string
    {
        $folderPath = "users/{$userId}/{$type}";
        if(!$this->directoryExists($folderPath)){
            Storage::disk($this->disk)->makeDirectory($folderPath);
        }

        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs("users/{$userId}/{$type}", $fileName, $this->disk);
    }


    public function delete(string $path): void
    {
         Storage::disk($this->disk)->delete($path);
    }


    /**
     * delete directory when  Exists
     *
     * @param string $directoryPath
     * @return void
     */
    public function deleteDirectoryIfExists(string $directoryPath): void
    {
        if ($this->directoryExists($directoryPath)) {
            Storage::disk($this->disk)->deleteDirectory($directoryPath);
        }
    }

    
    /**
     *
     *!validate if Exists directory
     * @param string $directoryPath
     * @return bool
     */
    public function directoryExists(string $directoryPath): bool
    {
        return Storage::disk($this->disk)->exists($directoryPath);
    }

    public function url(string $path): string
    {

        $disk = Storage::disk($this->disk);

        if ($this->disk === 's3') {
            // Generate signed URL for S3
            return $disk->temporaryUrl($path, now()->addMinutes(30));
        }
        // Otherwise, use regular URL (for local/public)
        return $disk->url($path);

    }

    public function temporaryUrl(string $path, DateTimeInterface $expiration): string
    {
        return Storage::disk($this->disk)->temporaryUrl($path, $expiration);
    }
}