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
            'status' => $this->status,
            'priority' => $this->priority,

            'customer' => $this->whenLoaded(
                'customer',
                fn() => $this->customer->name
            ),

            'comments_count' => $this->whenCounted('comments'),

            'created_at' => $this->created_at->format('d M Y, h:i A'),
        ];
    }
}
