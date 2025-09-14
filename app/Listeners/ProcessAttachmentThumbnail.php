<?php

namespace App\Listeners;

use App\Events\AttachmentUploaded;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ProcessAttachmentThumbnail implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(AttachmentUploaded $event): void
    {
        $attachment = $event->attachment;
        
        // Only process images
        if (!$attachment->isImage()) {
            return;
        }
        
        try {
            $originalPath = Storage::path($attachment->path);
            $thumbnailPath = 'thumbnails/' . pathinfo($attachment->path, PATHINFO_FILENAME) . '_thumb.jpg';
            
            // Create thumbnail
            Image::make($originalPath)
                ->resize(300, 300, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('jpg', 80)
                ->save(Storage::path($thumbnailPath));
            
            // Update attachment with thumbnail path
            $attachment->update(['thumbnail_path' => $thumbnailPath]);
            
        } catch (\Exception $e) {
            // Log error but don't fail the job
            \Log::error('Failed to create thumbnail for attachment: ' . $attachment->id, [
                'error' => $e->getMessage()
            ]);
        }
    }
}
