<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ProviderProfile;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Http\Resources\ProviderResource;
use App\Http\Resources\UserResource;
class ProfileController extends Controller
{
    use ApiResponse;

    public function show()
    {
        $user = auth()->user();
        
        // Load relationships needed for complete profile
        $user->load(['area.city.governorate']);
        
        if ($user->role === 'P') {
            $user->load(['providerProfile.service']);
        }
        
        $profileData = $user->role === 'P' ? new ProviderResource($user) : new UserResource($user);

        return $this->success($profileData, 'تم استرجاع بيانات الملف الشخصي بنجاح');
    }

    public function update(Request $request)
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return $this->error('المستخدم غير موجود', null, 401);
            }
            
            $request->validate([
                'phone' => 'nullable|string|max:20|unique:users,phone,' . $user->id,
                'date_of_birth' => 'nullable|date|before:2010-01-01',
                'area_id' => 'nullable|exists:areas,id',
                'password' => 'nullable|string|min:8|confirmed',
            ]);
            
            // Only allow updating these specific fields
            $updateData = $request->only(['phone', 'date_of_birth', 'area_id']);
            
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            // Log what we're updating for debugging
            \Log::info('Updating user profile', [
                'user_id' => $user->id,
                'update_data' => $updateData,
                'request_all' => $request->all()
            ]);

            $result = $user->update($updateData);
            
            \Log::info('Update result', [
                'result' => $result,
                'user_after_update' => $user->fresh()->toArray()
            ]);

            if ($user->role === 'P' && $request->has('provider_profile')) {
                $providerData = $request->validate([
                    'provider_profile.title' => 'nullable|string|max:255',
                    'provider_profile.description' => 'nullable|string|max:1000',
                    'provider_profile.price' => 'nullable|numeric|min:0',
                    'provider_profile.duration' => 'nullable|integer|min:1',
                ]);

                if ($user->providerProfile) {
                    $user->providerProfile->update($providerData['provider_profile']);
                }
            }

            // Return updated profile with proper relationships loaded
            $user->load(['area.city.governorate']);
            if ($user->role === 'P') {
                $user->load(['providerProfile.service']);
            }

            $profileData = $user->role === 'P' ? new ProviderResource($user) : new UserResource($user);
            
            return $this->success($profileData, 'تم تحديث الملف الشخصي بنجاح');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in profile update', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return $this->error('خطأ في التحقق من البيانات', $e->errors(), 422);
        } catch (\Exception $e) {
            \Log::error('Profile update error: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all()
            ]);
            return $this->error('حدث خطأ أثناء تحديث الملف الشخصي', null, 500);
        }
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'confirmation' => 'required|string|in:DELETE',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->password, $user->password)) {
            return $this->error(null, 'كلمة المرور غير صحيحة', 422);
        }

        return DB::transaction(function () use ($user) {
            if ($user->role === 'P') {
                $user->providerProfile()->delete();
            }

            $user->bookings()->delete();
            
            $user->tokens()->delete();
            
            $user->delete();

            return $this->success(null, 'تم حذف الحساب بنجاح');
        });
    }

    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/profiles'), $imageName);
            
            if ($user->image && file_exists(public_path('images/profiles/' . $user->image))) {
                unlink(public_path('images/profiles/' . $user->image));
            }

            $user->update(['image' => $imageName]);
        }

        return $this->success($user, 'تم تحديث صورة الملف الشخصي بنجاح');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return $this->error(null, 'كلمة المرور الحالية غير صحيحة', 422);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return $this->success(null, 'تم تغيير كلمة المرور بنجاح');
    }

    public function deactivateAccount()
    {
        $user = auth()->user();
        
        $user->update(['is_active' => false]);
        
        $user->tokens()->delete();

        return $this->success(null, 'تم تعطيل الحساب بنجاح');
    }
}
