<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Slot;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = Booking::with(['slot.providerProfile.user', 'slot.providerProfile.service'])
            ->where('user_id', $user->id);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        return $this->success($bookings, 'تم استرجاع الحجوزات بنجاح');
    }

    public function store(Request $request)
    {
        $request->validate([
            'slot_id' => 'required|exists:slots,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $slot = Slot::findOrFail($request->slot_id);

        if (!$slot->isAvailable()) {
            return $this->error('هذا الموعد غير متاح للحجز', null, 422);
        }

        // Check if slot is already booked
        $existingBooking = Booking::where('slot_id', $slot->id)->first();
        if ($existingBooking) {
            return $this->error('هذا الموتم محجوز بالفعل', null, 422);
        }

        return DB::transaction(function () use ($request, $user, $slot) {
            $booking = Booking::create([
                'user_id' => $user->id,
                'slot_id' => $slot->id,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            $slot->update(['status' => 'B']);

            return $this->success($booking->load(['slot.providerProfile.user']), 'تم إنشاء الحجز بنجاح', 201);
        });
    }

    public function show($id)
    {
        $user = auth()->user();
        
        $booking = Booking::with(['slot.providerProfile.user', 'slot.providerProfile.service'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return $this->success($booking, 'تم استرجاع تفاصيل الحجز بنجاح');
    }

    public function confirm($id)
    {
        $user = auth()->user();
        
        $booking = Booking::where('user_id', $user->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $booking->update(['status' => 'confirmed']);

        return $this->success($booking, 'تم تأكيد الحجز بنجاح');
    }

    public function cancel($id)
    {
        $user = auth()->user();
        
        $booking = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->findOrFail($id);

        return DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            
            $slot = $booking->slot;
            $slot->update(['status' => 'A']);

            return $this->success($booking, 'تم إلغاء الحجز بنجاح');
        });
    }

    public function complete($id)
    {
        $user = auth()->user();
        
        $booking = Booking::where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->findOrFail($id);

        $booking->update(['status' => 'completed']);

        return $this->success($booking, 'تم إكمال الحجز بنجاح');
    }

    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'provider_profile_id' => 'nullable|exists:provider_profiles,id',
        ]);

        $query = Slot::with(['providerProfile.user', 'providerProfile.service'])
            ->where('date', $request->date)
            ->where('status', 'A')
            ->whereDoesntHave('bookings', function ($q) {
                $q->whereIn('status', ['pending', 'confirmed']);
            });

        if ($request->provider_profile_id) {
            $query->where('provider_profile_id', $request->provider_profile_id);
        }

        $slots = $query->orderBy('start_time')->get();

        return $this->success($slots, 'تم استرجاع المواعيد المتاحة بنجاح');
    }
}
