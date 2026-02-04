<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProviderProfileRequest;
use App\Http\Requests\UpdateProviderProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Traits\ApiResponse;
use App\Traits\HasProviderImage;
use App\Http\Resources\UserResource;
class ProviderProfileController extends Controller
{
    use ApiResponse;
    use HasProviderImage;

    /**
     * Display the authenticated provider's profile.
     */
    public function index()
    {
        $user = Auth::user();
        $profile = $user->providerProfile()->with('service')->first();
        
        if (!$profile) {
            return $this->error('لا يوجد ملف شخصي للمزود', null, 404);
        }

        return $this->success($profile, 'تم استرجاع ملف المزود الشخصي بنجاح');
    }

    /**
     * Store a newly created provider profile.
     */
    public function store(StoreProviderProfileRequest $request)
    {
        $user = Auth::user();
        
        // Check if user already has a profile
        if ($user->providerProfile()->exists()) {
            return $this->error('المزود لديه ملف شخصي بالفعل', null, 422);
        }

        $validated = $request->validated();
        
        // Handle image upload using the trait
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image');
        }

        $validated['user_id'] = $user->id;

        $profile = ProviderProfile::create($validated);

        return $this->success($profile->load('service'), 'تم إنشاء ملف المزود الشخصي بنجاح', 201);
    }

    /**
     * Display the specified provider profile.
     */
    public function show($id)
    {
        $profile = ProviderProfile::with(['user', 'service'])->findOrFail($id);
        
        return $this->success($profile, 'تم استرجاع ملف المزود الشخصي بنجاح');
    }

    /**
     * Update the authenticated provider's profile.
     */
    public function update(UpdateProviderProfileRequest $request)
    {
    
        
        $user = Auth::user();
        $profile = $user->providerProfile()->first();

        if (!$profile) {
            return $this->error('لا يوجد ملف شخصي للمزود', null, 404);
        }

        $validated = $request->validated();
        
        // Debug: Log the validated data
        \Log::info('Update request validated data:', $validated);
        \Log::info('Original profile data:', $profile->toArray());

        // Handle image upload using the trait
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image');
            \Log::info('Image file detected');
        }

        // Debug: Check if there are any changes
        $changes = array_diff($validated, $profile->toArray());
        \Log::info('Changes detected:', $changes);

        $profile->update($validated);

        return $this->success($profile->load('service'), 'تم تحديث ملف المزود الشخصي بنجاح');
    }

    /**
     * Remove the authenticated provider's profile.
     */
    public function destroy()
    {
        $user = Auth::user();
        $profile = $user->providerProfile()->first();

        if (!$profile) {
            return $this->error('لا يوجد ملف شخصي للمزود', null, 404);
        }

        // Image deletion is handled automatically by the HasProviderImage trait
        $profile->delete();

        return $this->success(null, 'تم حذف ملف المزود الشخصي بنجاح');
    }

    /**
     * Get all available services for providers to choose from.
     */
    public function getServicesWithCategories()
    {
        $services = Service::with('serviceCategory')->get();
        
        return $this->success($services, 'تم استرجاع الخدمات المتاحة بنجاح');
    }

    /**
     * Get provider's dashboard statistics.
     */
    public function getDashboard()
    {
        $user = Auth::user();
        $profile = $user->providerProfile;
        
        if (!$profile) {
            return $this->error('لا يوجد ملف شخصي للمزود', null, 404);
        }

        $stats = [
            'total_bookings' => $profile->bookings()->count(),
            'pending_bookings' => $profile->bookings()->where('bookings.status', 'pending')->count(),
            'confirmed_bookings' => $profile->bookings()->where('bookings.status', 'confirmed')->count(),
            'completed_bookings' => $profile->bookings()->where('bookings.status', 'completed')->count(),
            'cancelled_bookings' => $profile->bookings()->where('bookings.status', 'cancelled')->count(),
            'total_revenue' => $profile->bookings()->where('bookings.status', 'completed')->count() * $profile->price,
        ];

        return $this->success($stats, 'تم استرجاع إحصائيات لوحة التحكم بنجاح');
    }
}
