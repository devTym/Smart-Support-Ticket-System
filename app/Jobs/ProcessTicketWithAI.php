<?php

namespace App\Jobs;

use App\Enums\TicketAiStatus;
use App\Models\Ticket;
use App\Services\Ai\TicketAiClientInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessTicketWithAI implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [10, 30, 60];

    public function __construct(public readonly int $ticketId) {}

    public function handle(TicketAiClientInterface $aiClient): void
    {
        try {
            $ticket = Ticket::query()->findOrFail($this->ticketId);
        } catch (ModelNotFoundException) {
            return;
        }

        if (in_array($ticket->ai_status, [
            TicketAiStatus::DONE,
            TicketAiStatus::PROCESSING,
        ], true)) {
            return;
        }

        Log::info('AI processing started', [
            'ticket_id' => $this->ticketId,
        ]);

        $ticket->ai_status = TicketAiStatus::PROCESSING;
        $ticket->ai_error = null;
        $ticket->save();

        try {
            $result = $aiClient->processTicket($ticket->title, $ticket->description);

            $ticket->category = $result->category;
            $ticket->sentiment = $result->sentiment;
            $ticket->urgency = $result->urgency;
            $ticket->suggested_reply = $result->reply;

            $ticket->ai_status = TicketAiStatus::DONE;
            $ticket->ai_error = null;
            $ticket->save();

            Log::info('AI processing finished', [
                'ticket_id' => $ticket->id
            ]);
        } catch (\Throwable $e) {
            $ticket->ai_status = TicketAiStatus::FAILED;
            $ticket->ai_error = $e->getMessage();
            $ticket->save();

            Log::error('AI processing failed', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
