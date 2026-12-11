<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketCommentRequest;
use App\Models\Ticket;
use App\Services\TicketNotificationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class TicketCommentController extends Controller
{
    use AuthorizesRequests;

    public function store(
        StoreTicketCommentRequest $request,
        Ticket $ticket,
        TicketNotificationService $notifications
    ) {
        $isInternal = $request->boolean('is_internal');

        if ($isInternal) {
            $this->authorize('commentInternally', $ticket);
        }

        $validated = $request->validated();
        $body = trim((string) ($validated['body'] ?? ''));
        $storedPaths = [];
        $comment = null;

        try {
            $comment = DB::transaction(function () use ($request, $ticket, $body, $isInternal, &$storedPaths) {
                $comment = $ticket->comments()->create([
                    'user_id' => $request->user()->id,
                    'body' => $body,
                    'is_internal' => $isInternal,
                ]);

                $attachments = $request->file('attachments', []);
                $attachments = is_array($attachments) ? $attachments : [$attachments];

                foreach ($attachments as $file) {
                    $path = $file->store('ticket-attachments/' . $ticket->id, 'local');

                    if ($path === false) {
                        throw new RuntimeException('No se pudo guardar el adjunto en el disco privado.');
                    }

                    $storedPaths[] = $path;

                    $comment->attachments()->create([
                        'ticket_id' => $ticket->id,
                        'user_id' => $request->user()->id,
                        'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                        'file_path' => $path,
                        'mime_type' => $file->getMimeType() ?: $file->getClientMimeType(),
                        'file_size' => (int) $file->getSize(),
                    ]);
                }

                return $comment;
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'No se pudo agregar el comentario. Intenta nuevamente.');
        }

        if ($comment) {
            $notifications->notifyCommentAdded($ticket, $comment, $request->user());
        }

        $params = ['ticket' => $ticket->id];
        $page = max(1, (int) $request->input('page', 1));

        if ($page > 1) {
            $params['page'] = $page;
        }

        return redirect()
            ->route('tickets.index', $params)
            ->with('success', $isInternal
                ? 'Nota interna agregada al ticket ' . $ticket->code . '.'
                : 'Comentario publicado en el ticket ' . $ticket->code . '.');
    }
}
