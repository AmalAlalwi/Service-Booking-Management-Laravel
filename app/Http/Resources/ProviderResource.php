<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProviderResource extends JsonResource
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
            'full_name' => $this->fullName(),
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'gender' => $this->gender,
            'area_id' => $this->area_id,
            'area' => $this->when($this->area, function () {
                return [
                    'id' => $this->area->id,
                    'name' => $this->area->name ?? null,
                ];
            }),
            'last_login_at' => $this->last_login_at,
            'is_active' => $this->is_active,
            'provider_profile' => $this->when($this->providerProfile, function () {
                return [
                    'id' => $this->providerProfile->id,
                    'title' => $this->providerProfile->title,
                    'description' => $this->providerProfile->description,
                    'price' => $this->providerProfile->price,
                    'duration' => $this->providerProfile->duration,
                    'image' => $this->providerProfile->image,
                    'service_id' => $this->providerProfile->service_id,
                    'service' => $this->when($this->providerProfile->service, function () {
                        return [
                            'id' => $this->providerProfile->service->id,
                            'name' => $this->providerProfile->service->name ?? null,
                            'category' => $this->when($this->providerProfile->service->category, function () {
                                return [
                                    'id' => $this->providerProfile->service->category->id,
                                    'name' => $this->providerProfile->service->category->name ?? null,
                                ];
                            }),
                        ];
                    }),
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
