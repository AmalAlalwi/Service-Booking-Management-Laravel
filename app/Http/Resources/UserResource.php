<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'gender' => $this->gender,
            'area_id' => $this->area_id,
            'address' => $this->formatFullAddress($this),
            'date_of_birth' => $this->date_of_birth,
            'last_login_at' => $this->last_login_at,
            'is_active' => $this->is_active,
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
