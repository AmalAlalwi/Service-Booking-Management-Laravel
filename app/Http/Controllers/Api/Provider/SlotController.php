<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Models\Slot;
use App\Models\ProviderProfile;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SlotController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $query = Slot::where('provider_profile_id', $provider->id);

        if ($request->date) {
            $query->whereDate('date', $request->date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $slots = $query->orderBy('date')->orderBy('start_time')->get();

        return $this->success($slots, 'تم استرجاع المواعيد بنجاح');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time'
        ]);

        $existingSlot = Slot::where('provider_profile_id', $provider->id)
            ->whereDate('date', $request->date)
            ->where('start_time', $request->start_time)
            ->first();

        if ($existingSlot) {
            return $this->error('هذا الموعد محجوز بالفعل في هذا التوقيت', null, 422);
        }

        $slot = Slot::create([
            'provider_profile_id' => $provider->id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'A',
        ]);

        return $this->success($slot, 'تم إضافة الموعد بنجاح', 201);
    }

    public function show($id)
    {
        $user = auth()->user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $slot = Slot::where('provider_profile_id', $provider->id)
            ->findOrFail($id);

        return $this->success($slot, 'تم استرجاع تفاصيل الموعد بنجاح');
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $slot = Slot::where('provider_profile_id', $provider->id)
            ->findOrFail($id);

        if ($slot->current_bookings > 0) {
            return $this->error('لا يمكن تعديل موعد لديه حجوزات', null, 422);
        }

        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time'
        ]);

        $existingSlot = Slot::where('provider_profile_id', $provider->id)
            ->whereDate('date', $request->date)
            ->where('start_time', $request->start_time)
            ->where('id', '!=', $slot->id)
            ->first();

        if ($existingSlot) {
            return $this->error('هذا الموعد محجوز بالفعل في هذا التوقيت', null, 422);
        }

        $slot->update([
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => $request->status ?? $slot->status,
        ]);

        return $this->success($slot, 'تم تحديث الموعد بنجاح');
    }

    public function destroy($id)
    {
        $user = auth()->user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $slot = Slot::where('provider_profile_id', $provider->id)
            ->findOrFail($id);

        if ($slot->current_bookings > 0) {
            return $this->error('لا يمكن حذف موعد لديه حجوزات', null, 422);
        }

        $slot->delete();

        return $this->success(null, 'تم حذف الموعد بنجاح');
    }

    public function bulkCreate(Request $request)
    {
        $user = auth()->user();
        
        // Check if user is a provider
        if ($user->role !== 'P') {
            return $this->error('غير مصرح لك بالوصول إلى هذه البيانات', null, 403);
        }
        
        $provider = $user->providerProfile;
        
        if (!$provider) {
            return $this->error('لم يتم العثور على ملف المزود، يرجى إنشاء ملف المزود أولاً', null, 404);
        }

        $request->validate([
            'slots' => 'required|array|min:1|max:50',
            'slots.*.date' => 'required|date|after_or_equal:today',
            'slots.*.start_time' => 'required|date_format:H:i',
            'slots.*.end_time' => 'required|date_format:H:i|after:slots.*.start_time',
            'slots.*.max_bookings' => 'nullable|integer|min:1|max:10',
        ]);

        $createdSlots = [];
        $errors = [];

        foreach ($request->slots as $index => $slotData) {
            $existingSlot = Slot::where('provider_profile_id', $provider->id)
                ->whereDate('date', $slotData['date'])
                ->where('start_time', $slotData['start_time'])
                ->first();

            if ($existingSlot) {
                $errors[] = "الموعد رقم " . ($index + 1) . " محجوز بالفعل";
                continue;
            }

            $slot = Slot::create([
                'provider_profile_id' => $provider->id,
                'date' => $slotData['date'],
                'start_time' => $slotData['start_time'],
                'end_time' => $slotData['end_time'],
                'max_bookings' => $slotData['max_bookings'] ?? 1,
                'status' => 'available',
            ]);

            $createdSlots[] = $slot;
        }

        $message = count($createdSlots) > 0 
            ? 'تم إضافة ' . count($createdSlots) . ' موعد بنجاح' 
            : 'لم يتم إضافة أي موعد';

        if (count($errors) > 0) {
            $message .= '. أخطاء: ' . implode(', ', $errors);
        }

        return $this->success($createdSlots, $message);
    }
}
