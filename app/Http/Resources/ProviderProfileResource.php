<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProviderProfileResource extends JsonResource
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
            'user_id' => $this->user_id,
            'service_id' => $this->service_id,
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'duration' => $this->duration,
            'image' => $this->image,
            'user' => new UserResource($this->whenLoaded('user')),
            'service' => new ServiceResource($this->whenLoaded('service')),
            'address' => $this->whenLoaded('user', function() {
                return $this->formatFullAddress($this->user);
            }),
            'slots' => SlotResource::collection($this->whenLoaded('slots')),
            'available_slots' => SlotResource::collection($this->whenLoaded('slots')),
            'available_slots_count' => $this->whenLoaded('slots', function() {
                return $this->slots->count();
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function formatFullAddress($user)
    {
        if (!$user->area) {
            return null;
        }

        $parts = [];
        
        // Add area name
        if ($user->area->name) {
            $parts[] = 'منطقة ' . $user->area->name;
        }
        
        // Add city name
        if ($user->area->city && $user->area->city->name) {
            $parts[] = 'مدينة ' . $user->area->city->name;
        }
        
        // Add governorate name
        if ($user->area->city && $user->area->city->governorate && $user->area->city->governorate->name) {
            $parts[] = 'محافظة ' . $user->area->city->governorate->name;
        }

        return !empty($parts) ? implode('، ', $parts) : null;
    }
}
