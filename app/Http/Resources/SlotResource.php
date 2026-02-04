<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SlotResource extends JsonResource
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
            'provider_profile_id' => $this->provider_profile_id,
            'date' => $this->date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'status' => $this->status,
            'status_text' => $this->getStatusText(),
            'provider_profile' => new ProviderProfileResource($this->whenLoaded('providerProfile')),
            'booking' => $this->whenLoaded('booking'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
    
    private function getStatusText(): string
    {
        return match($this->status) {
            'A' => 'متاح',
            'B' => 'محجوز',
            'U' => 'غير متاح',
            default => 'غير معروف',
        };
    }
}
