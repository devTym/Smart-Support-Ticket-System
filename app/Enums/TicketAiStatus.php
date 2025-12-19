<?php

namespace App\Enums;

enum TicketAiStatus: string
{
    case PENDING    = 'pending';
    case PROCESSING = 'processing';
    case DONE       = 'done';
    case FAILED     = 'failed';
}
