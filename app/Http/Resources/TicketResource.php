<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status->value,
            'category' => $this->category?->value,
            'sentiment' => $this->sentiment?->value,
            'urgency' => $this->urgency?->value,
            'ai_status' => $this->ai_status->value,
            'suggested_reply' => $this->suggested_reply,
            'ai_error' => $this->ai_error,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
