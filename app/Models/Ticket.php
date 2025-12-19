<?php

namespace App\Models;

use App\Enums\TicketAiStatus;
use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;
use App\Enums\TicketStatus;
use App\Enums\TicketUrgency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'category',
        'sentiment',
        'suggested_reply',
        'urgency',
        'ai_status',
        'ai_error',
    ];

    protected $casts = [
        'status'    => TicketStatus::class,
        'category'  => TicketCategory::class,
        'sentiment' => TicketSentiment::class,
        'urgency'   => TicketUrgency::class,
        'ai_status' => TicketAiStatus::class,
    ];

    protected $attributes = [
        'status'    => TicketStatus::OPEN->value,
        'ai_status' => TicketAiStatus::PENDING->value,
    ];
}
