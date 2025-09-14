<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Task;
use App\Events\AttachmentUploaded;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $attachments = $task->attachments()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($attachments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $validated = $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments/' . $task->id, 'public');

        $attachment = Attachment::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        $attachment->load('user');

        event(new AttachmentUploaded($attachment));

        return response()->json($attachment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Attachment $attachment): JsonResponse
    {
        $this->authorize('view', $attachment->task);

        $attachment->load('user');

        return response()->json($attachment);
    }

    /**
     * Download the attachment file
     */
    public function download(Attachment $attachment): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorize('view', $attachment->task);

        return Storage::disk('public')->download($attachment->path, $attachment->name);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attachment $attachment): JsonResponse
    {
        $this->authorize('view', $attachment->task);

        // Only allow the uploader to delete
        if ($attachment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Delete file from storage
        Storage::disk('public')->delete($attachment->path);
        if ($attachment->thumbnail_path) {
            Storage::disk('public')->delete($attachment->thumbnail_path);
        }

        $attachment->delete();

        return response()->json(null, 204);
    }
}
