<?php

namespace App\DTO;

class CreateTicketData
{
    public function __construct(
        public readonly string $title,
        public readonly string $description,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'],
        );
    }
}
