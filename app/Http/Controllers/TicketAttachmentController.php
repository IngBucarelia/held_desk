<?php

namespace App\Http\Controllers;

use App\Models\TicketAttachment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;

class TicketAttachmentController extends Controller
{
    use AuthorizesRequests;

    public function download(TicketAttachment $attachment)
    {
        $this->authorize('download', $attachment);

        $disk = Storage::disk('local');

        if (! $disk->exists($attachment->file_path)) {
            abort(404, 'El archivo solicitado no está disponible.');
        }

        return $disk->download($attachment->file_path, $attachment->original_name);
    }
}
