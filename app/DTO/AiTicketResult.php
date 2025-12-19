<?php

namespace App\DTO;

use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;
use App\Enums\TicketUrgency;

final class AiTicketResult
{
    public function __construct(
        public readonly TicketCategory $category,
        public readonly TicketSentiment $sentiment,
        public readonly TicketUrgency $urgency,
        public readonly string $reply,
    ) {}
}
