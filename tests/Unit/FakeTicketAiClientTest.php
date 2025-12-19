<?php

namespace Tests\Unit;

use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;
use App\Enums\TicketUrgency;
use App\Services\Ai\FakeTicketAiClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class FakeTicketAiClientTest extends TestCase
{
    #[DataProvider('ticketsDataByCategory')]
    public function test_fake_ai_mapping(
        string $title,
        string $description,
        TicketCategory $expectedCategory,
        TicketSentiment $expectedSentiment,
        TicketUrgency $expectedUrgency,
        string $expectedReply,
    ): void {
        $client = new FakeTicketAiClient();

        $result = $client->processTicket($title, $description);

        $this->assertSame($expectedCategory, $result->category);
        $this->assertSame($expectedSentiment, $result->sentiment);
        $this->assertSame($expectedUrgency, $result->urgency);
        $this->assertSame($expectedReply, $result->reply);
    }

    public static function ticketsDataByCategory(): array
    {
        return [
            'billing negative -> high' => [
                'Payment failed',
                'payment description',
                TicketCategory::BILLING,
                TicketSentiment::NEGATIVE,
                TicketUrgency::HIGH,
                'Fake billing report',
            ],
            'technical neutral -> medium' => [
                'Tech issue',
                'technical description',
                TicketCategory::TECHNICAL,
                TicketSentiment::NEUTRAL,
                TicketUrgency::MEDIUM,
                'Fake technical report',
            ],
            'general positive -> low' => [
                'General issue',
                'general positive description',
                TicketCategory::GENERAL,
                TicketSentiment::POSITIVE,
                TicketUrgency::LOW,
                'Fake report',
            ],
        ];
    }
}
