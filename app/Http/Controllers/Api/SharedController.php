<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ProviderProfile;
use App\Models\Slot;
use App\Models\Governorate;
use App\Models\City;
use App\Models\Area;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\ServiceCategoryResource;
use App\Http\Resources\ProviderResource;
use App\Http\Resources\ProviderProfileResource;
use App\Http\Resources\ServiceWithProvidersResource;
use App\Http\Resources\SlotResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SharedController extends Controller
{
    use ApiResponse;

    /**
     * Get all service categories for select dropdown.
     */
    public function getCategories()
    {
        $categories = ServiceCategory::get();

        return $this->success(ServiceCategoryResource::collection($categories), 'تم استرجاع تصنيفات الخدمات بنجاح');
    }

    /**
     * Search services by category ID with autocomplete functionality.
     */
    public function searchServicesByCategoryAutocomplete(Request $request)
    {
        $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'query' => 'nullable|string|max:100'
        ]);

        $categoryId = $request->service_category_id;
        $searchTerm = $request->input('query');

        $query = Service::where('service_category_id', $categoryId);

        // Apply search filter if search term is provided
        if ($searchTerm) {
            $query->where('name', 'LIKE', '%' . $searchTerm . '%');
        }

        $services = $query->get();

        return $this->success(ServiceResource::collection($services), 'تم البحث عن الخدمات بنجاح');
    }

    /**
     * Get services by category ID (for initial load).
     */
    public function getServicesByCategory($categoryId)
    {
        $services = Service::where('service_category_id', $categoryId)->get();

        return $this->success(ServiceResource::collection($services), 'تم استرجاع الخدمات حسب التصنيف بنجاح');
    }

    /**
     * Get service details by ID.
     */
    public function getServiceDetails($serviceId)
    {
        $service = Service::with('serviceCategory')
            ->findOrFail($serviceId);

        return $this->success(new ServiceResource($service), 'تم استرجاع تفاصيل الخدمة بنجاح');
    }

    /**
     * Get all services with their providers and available slots.
     */
    public function getAllServicesWithProviders()
    {
        $services = Service::with(['providerProfiles' => function ($query) {
            $query->with(['user' => function ($userQuery) {
                $userQuery->with(['area.city.governorate'])->where('is_active', true);
            }, 'slots' => function ($slotQuery) {
                $slotQuery->where('date', '>=', now()->toDateString())
                    ->where('status', 'A')
                    ->orderBy('date')
                    ->orderBy('start_time');
            }])
            ->whereHas('user', function ($userQuery) {
                $userQuery->where('is_active', true);
            });
        }])
        ->whereHas('providerProfiles', function ($query) {
            $query->whereHas('user', function ($userQuery) {
                $userQuery->where('is_active', true);
            });
        })
        ->get();

        return $this->success(ServiceWithProvidersResource::collection($services), 'تم استرجاع الخدمات والمزودين والمواعيد المتاحة بنجاح');
    }

    /**
     * Get service details with providers and their slots.
     */
    public function getServiceWithProviders($serviceId)
    {
        $service = Service::with(['providerProfiles' => function ($query) {
            $query->with(['user' => function ($userQuery) {
                $userQuery->with(['area.city.governorate'])->where('is_active', true);
            }, 'slots' => function ($slotQuery) {
                $slotQuery->where('date', '>=', now()->toDateString())
                    ->where('status', 'A')
                    ->orderBy('date')
                    ->orderBy('start_time');
            }])
            ->whereHas('user', function ($userQuery) {
                $userQuery->where('is_active', true);
            });
        }])
        ->whereHas('providerProfiles', function ($query) {
            $query->whereHas('user', function ($userQuery) {
                $userQuery->where('is_active', true);
            });
        })
        ->findOrFail($serviceId);

        return $this->success(new ServiceWithProvidersResource($service), 'تم استرجاع تفاصيل الخدمة والمزودين والمواعيد المتاحة بنجاح');
    }

    /**
     * Get available slots for a specific provider profile.
     */
    public function getProviderSlots($providerProfileId)
    {
        $providerProfile = ProviderProfile::with(['user'])
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->findOrFail($providerProfileId);

        $slots = Slot::where('provider_profile_id', $providerProfileId)
            ->where('date', '>=', now()->toDateString())
            ->where('status', 'A')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return $this->success([
            'provider' => new ProviderProfileResource($providerProfile),
            'slots' => SlotResource::collection($slots)
        ], 'تم استرجاع مواعيد المزود بنجاح');
    }

    /**
     * Get governorates with autocomplete functionality.
     */
    public function getGovernorates(Request $request)
    {
        $query = Governorate::query();

        // Accept both 'search' and 'query' parameters for flexibility
        $searchTerm = $request->get('search') ?? $request->get('query');

        if ($searchTerm) {
            $query->where('name', 'LIKE', "%{$searchTerm}%");
        }

        $governorates = $query->orderBy('name')->get();

        return $this->success($governorates, 'تم استرجاع المحافظات بنجاح');
    }

    /**
     * Get cities by governorate with autocomplete functionality.
     */
    public function getCitiesByGovernorate(Request $request, $governorateId)
    {
        $query = City::where('governorate_id', $governorateId);

        // Accept both 'search' and 'query' parameters for flexibility
        $searchTerm = $request->get('search') ?? $request->get('query');

        if ($searchTerm) {
            $query->where('name', 'LIKE', "%{$searchTerm}%");
        }

        $cities = $query->orderBy('name')->get();

        return $this->success($cities, 'تم استرجاع المدن بنجاح');
    }

    /**
     * Get areas by city with autocomplete functionality.
     */
    public function getAreasByCity(Request $request, $cityId)
    {
        $query = Area::where('city_id', $cityId);
        $searchTerm = $request->get('search') ?? $request->get('query');
        if ($searchTerm) {
            $query->where('name', 'LIKE', "%{$searchTerm}%");
        }

        $areas = $query->orderBy('name')->get();

        return $this->success($areas, 'تم استرجاع المناطق بنجاح');
    }

    /**
     * Get all service providers with their slots.
     */
    public function getAllProvidersWithSlots()
    {
        $providers = ProviderProfile::with(['user' => function ($userQuery) {
                $userQuery->with(['area.city.governorate'])->where('is_active', true);
            }, 'service', 'slots' => function ($slotQuery) {
                $slotQuery->where('date', '>=', now()->toDateString())
                    ->orderBy('date')
                    ->orderBy('start_time');
            }])
            ->whereHas('user', function ($userQuery) {
                $userQuery->where('is_active', true);
            })
            ->get();

        return $this->success(ProviderProfileResource::collection($providers), 'تم استرجاع مزودي الخدمة والمواعيد بنجاح');
    }

    /**
     * Get services by category ID with providers that have available slots.
     */
    public function getServicesByCategoryWithProviders($categoryId)
    {
        $services = Service::where('service_category_id', $categoryId)
            ->with(['providerProfiles' => function ($query) {
                $query->with(['user' => function ($userQuery) {
                    $userQuery->with(['area.city.governorate'])->where('is_active', true);
                }, 'slots' => function ($slotQuery) {
                    $slotQuery->where('date', '>=', now()->toDateString())
                        ->where('status', 'A')
                        ->orderBy('date')
                        ->orderBy('start_time');
                }])
                ->whereHas('user', function ($userQuery) {
                    $userQuery->where('is_active', true);
                })
                ->whereHas('slots', function ($slotQuery) {
                    $slotQuery->where('date', '>=', now()->toDateString())
                        ->where('status', 'A');
                });
            }])
            ->whereHas('providerProfiles', function ($query) {
                $query->whereHas('user', function ($userQuery) {
                    $userQuery->where('is_active', true);
                })
                ->whereHas('slots', function ($slotQuery) {
                    $slotQuery->where('date', '>=', now()->toDateString())
                        ->where('status', 'A');
                });
            })
            ->get();

        return $this->success(ServiceWithProvidersResource::collection($services), 'تم استرجاع الخدمات حسب التصنيف مع المزودين المتاحين بنجاح');
    }
}
