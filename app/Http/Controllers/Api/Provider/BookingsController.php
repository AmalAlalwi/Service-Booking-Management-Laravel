<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Slot;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingsController extends Controller
{
    use ApiResponse;

    /**
     * Get provider's bookings.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $query = $provider->bookings()->with(['user', 'slot']);

        // Filter by status if provided
        if ($request->status) {
            $query->where('bookings.status', $request->status);
        }

        // Filter by date if provided
        if ($request->date) {
            $query->whereHas('slot', function ($slotQuery) use ($request) {
                $slotQuery->whereDate('date', $request->date);
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        return $this->success($bookings, 'تم استرجاع حجوزات المزود بنجاح');
    }

    /**
     * Get specific booking details.
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $booking = $provider->bookings()
            ->with(['user', 'slot'])
            ->where('bookings.id', $id)
            ->first();

        if (!$booking) {
            return $this->error('لم يتم العثور على الحجز', null, 404);
        }

        return $this->success($booking, 'تم استرجاع تفاصيل الحجز بنجاح');
    }

    /**
     * Confirm a booking.
     */
    public function confirm($id)
    {
        $user = Auth::user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $booking = $provider->bookings()->where('bookings.id', $id)->first();
        
        if (!$booking) {
            return $this->error('لم يتم العثور على الحجز', null, 404);
        }

        if ($booking->status !== 'pending') {
            return $this->error('لا يمكن تأكيد هذا الحجز حالياً', null, 422);
        }

        $booking->update(['status' => 'confirmed']);

        return $this->success($booking, 'تم تأكيد الحجز بنجاح');
    }

    /**
     * Cancel a booking.
     */
    public function cancel($id)
    {
        $user = Auth::user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $booking = $provider->bookings()->where('bookings.id', $id)->first();
        
        if (!$booking) {
            return $this->error('لم يتم العثور على الحجز', null, 404);
        }

        if ($booking->status === 'completed') {
            return $this->error('لا يمكن إلغاء حجز مكتمل', null, 422);
        }

        // Update booking status to cancelled
        $booking->update(['status' => 'cancelled']);

        // Update slot status back to available
        if ($booking->slot) {
            $booking->slot->update(['status' => 'A']);
        }

        return $this->success($booking, 'تم إلغاء الحجز بنجاح');
    }

    /**
     * Complete a booking.
     */
    public function complete($id)
    {
        $user = Auth::user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $booking = $provider->bookings()->where('bookings.id', $id)->first();
        
        if (!$booking) {
            return $this->error('لم يتم العثور على الحجز', null, 404);
        }

        if ($booking->status !== 'confirmed') {
            return $this->error('لا يمكن إكمال هذا الحجز، يجب تأكيده أولاً', null, 422);
        }

        // Update booking status to completed
        $booking->update(['status' => 'completed']);

        // Update slot status to completed as well
        if ($booking->slot) {
            $booking->slot->update(['status' => 'C']);
        }

        return $this->success($booking, 'تم إكمال الحجز بنجاح');
    }

    /**
     * Get booking statistics.
     */
    public function statistics()
    {
        $user = Auth::user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $stats = [
            'total_bookings' => $provider->bookings()->count(),
            'pending_bookings' => $provider->bookings()->where('bookings.status', 'pending')->count(),
            'confirmed_bookings' => $provider->bookings()->where('bookings.status', 'confirmed')->count(),
            'completed_bookings' => $provider->bookings()->where('bookings.status', 'completed')->count(),
            'cancelled_bookings' => $provider->bookings()->where('bookings.status', 'cancelled')->count(),
            'total_revenue' => $provider->bookings()->where('bookings.status', 'completed')->count() * $provider->price,
        ];

        return $this->success($stats, 'تم استرجاع إحصائيات الحجوزات بنجاح');
    }
}
