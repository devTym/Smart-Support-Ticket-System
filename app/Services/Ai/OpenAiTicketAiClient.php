<?php

namespace App\Services\Ai;

use App\DTO\AiTicketResult;
use App\Enums\TicketCategory;
use App\Enums\TicketSentiment;
use App\Enums\TicketUrgency;
use OpenAI\Laravel\Facades\OpenAI;

final class OpenAiTicketAiClient implements TicketAiClientInterface
{
    public function processTicket(string $title, string $description): AiTicketResult
    {
        $model = env('OPENAI_MODEL', 'gpt-4o-mini');

        $schema = [
            'type' => 'object',
            'additionalProperties' => false,
            'properties' => [
                'category' => [
                    'type' => 'string',
                    'enum' => array_map(fn (TicketCategory $c) => $c->value, TicketCategory::cases()),
                ],
                'sentiment' => [
                    'type' => 'string',
                    'enum' => array_map(fn (TicketSentiment $s) => $s->value, TicketSentiment::cases()),
                ],
                'urgency' => [
                    'type' => 'string',
                    'enum' => array_map(fn (TicketUrgency $u) => $u->value, TicketUrgency::cases()),
                ],
                'reply' => ['type' => 'string'],
            ],
            'required' => ['category', 'sentiment', 'urgency', 'reply'],
        ];

        $response = OpenAI::responses()->create([
            'model' => $model,
            'input' => [
                ['role' => 'system', 'content' => $this->systemPrompt()],
                ['role' => 'user', 'content' => $this->userPrompt($title, $description)],
            ],
            'text' => [
                'format' => [
                    'type' => 'json_schema',
                    'name' => 'ticket_response',
                    'strict' => true,
                    'schema' => $schema,
                ],
            ],
            'store' => false,
        ]);

        $content = $response->outputText ?? null;
        if (!is_string($content) || $content === '') {
            throw new \RuntimeException('OpenAI returned empty content.');
        }

        $json = json_decode($content, true);
        if (!is_array($json)) {
            throw new \RuntimeException('OpenAI returned non-JSON content.');
        }

        $category = TicketCategory::tryFrom((string)($json['category'] ?? '')) ?? TicketCategory::GENERAL;
        $sentiment = TicketSentiment::tryFrom((string)($json['sentiment'] ?? '')) ?? TicketSentiment::NEUTRAL;
        $urgency = TicketUrgency::tryFrom((string)($json['urgency'] ?? '')) ?? TicketUrgency::MEDIUM;
        $reply = is_string($json['reply'] ?? null) ? trim($json['reply']) : '';

        return new AiTicketResult($category, $sentiment, $urgency, $reply);
    }

    private function systemPrompt(): string
    {
        return implode(' ', [
            'You are a Helpful Customer Support Agent.',
            'Classify category, detect sentiment, set urgency, and draft a helpful reply.',
            'Urgency rule: Negative -> High, Neutral -> Medium, Positive -> Low.',
            'Return ONLY valid JSON matching the provided schema. No markdown. No extra keys.',
        ]);
    }

    private function userPrompt(string $title, string $description): string
    {
        return "Ticket title: {$title}\nTicket description: {$description}";
    }
}
