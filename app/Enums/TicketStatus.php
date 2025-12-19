<?php

namespace App\Enums;

enum TicketStatus: string
{
    case OPEN       = 'open';
    case PROCESSING = 'processing';
    case RESOLVED   = 'resolved';
}
