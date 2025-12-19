<?php

namespace App\Services\Ai;

use App\DTO\AiTicketResult;

interface TicketAiClientInterface
{
    public function processTicket(string $title, string $description): AiTicketResult;
}
