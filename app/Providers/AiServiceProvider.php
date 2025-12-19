<?php

namespace App\Providers;

use App\Services\Ai\FakeTicketAiClient;
use App\Services\Ai\OpenAiTicketAiClient;
use App\Services\Ai\TicketAiClientInterface;
use Illuminate\Support\ServiceProvider;

class AiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TicketAiClientInterface::class, function () {
            $driver = env('AI_DRIVER', 'fake');

            return match ($driver) {
                'openai' => $this->makeOpenAiClient(),
                default  => app(FakeTicketAiClient::class),
            };
        });
    }

    private function makeOpenAiClient(): OpenAiTicketAiClient
    {
        if (!env('OPENAI_API_KEY')) {
            throw new \RuntimeException('OPENAI_API_KEY is missing while AI_DRIVER=openai');
        }

        return app(OpenAiTicketAiClient::class);
    }
}
