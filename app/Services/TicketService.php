<?php

namespace App\Services;

use App\DTO\CreateTicketData;
use App\Enums\TicketAiStatus;
use App\Enums\TicketStatus;
use App\Models\Ticket;

class TicketService
{
    public function create(CreateTicketData $data): Ticket
    {
        return Ticket::create([
            'title' => $data->title,
            'description' => $data->description,
            'status' => TicketStatus::OPEN,
            'ai_status' => TicketAiStatus::PENDING,
        ]);
    }
}
