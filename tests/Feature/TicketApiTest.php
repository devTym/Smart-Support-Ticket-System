<?php

namespace Tests\Feature;

use App\Enums\TicketAiStatus;
use App\Enums\TicketStatus;
use App\Jobs\ProcessTicketWithAI;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_ticket_and_dispatches_job(): void
    {
        Queue::fake();

        $res = $this->postJson('/api/tickets', [
            'title' => 'Payment failed',
            'description' => 'Description text...',
        ])->assertCreated();

        $ticketId = $res->json('data.id');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticketId,
            'status' => TicketStatus::OPEN->value,
            'ai_status' => TicketAiStatus::PENDING->value,
        ]);

        Queue::assertPushed(ProcessTicketWithAI::class, fn (ProcessTicketWithAI $job) =>
            $job->ticketId === $ticketId
        );
    }

    public function test_show_returns_ticket(): void
    {
        $ticket = \App\Models\Ticket::create([
            'title' => 'Title',
            'description' => 'Description...',
        ]);

        $this->getJson("/api/tickets/{$ticket->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $ticket->id);
    }
}
