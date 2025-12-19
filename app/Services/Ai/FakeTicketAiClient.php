<?php

namespace App\Services\Ai;

use App\DTO\AiTicketResult;
use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;
use App\Enums\TicketUrgency;

final class FakeTicketAiClient implements TicketAiClientInterface
{
    public function processTicket(string $title, string $description): AiTicketResult
    {
        // Fake delay
        usleep(200000);

        $text = mb_strtolower($title . ' ' . $description);

        $category = match (true) {
            str_contains($text, 'pay') ||
            str_contains($text, 'invoice') ||
            str_contains($text, 'billing') => TicketCategory::BILLING,

            str_contains($text, 'tech') => TicketCategory::TECHNICAL,

            default => TicketCategory::GENERAL,
        };

        $sentiment = match (true) {
            str_contains($text, 'failed') ||
            str_contains($text, 'bad') => TicketSentiment::NEGATIVE,

            str_contains($text, 'positive') => TicketSentiment::POSITIVE,

            default => TicketSentiment::NEUTRAL,
        };

        $urgency = match ($sentiment) {
            TicketSentiment::NEGATIVE => TicketUrgency::HIGH,
            TicketSentiment::NEUTRAL => TicketUrgency::MEDIUM,
            TicketSentiment::POSITIVE => TicketUrgency::LOW,
        };

        $reply = match ($category) {
            TicketCategory::BILLING =>
            "Fake billing report",
            TicketCategory::TECHNICAL =>
            "Fake technical report",
            TicketCategory::GENERAL =>
            "Fake report",
        };

        return new AiTicketResult($category, $sentiment, $urgency, $reply);
    }
}
