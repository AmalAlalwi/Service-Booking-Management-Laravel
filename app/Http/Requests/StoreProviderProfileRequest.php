<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProviderProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => ['required', 'exists:services,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0'],
            'duration' => ['required', 'integer', 'min:15', 'max:480'], // 15 min to 8 hours
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'service_id.required' => 'حقل الخدمة مطلوب',
            'service_id.exists' => 'الخدمة المحددة غير موجودة',
            'title.required' => 'حقل العنوان مطلوب',
            'title.max' => 'العنوان يجب ألا يتجاوز 255 حرفاً',
            'description.required' => 'حقل الوصف مطلوب',
            'description.max' => 'الوصف يجب ألا يتجاوز 2000 حرف',
            'price.required' => 'حقل السعر مطلوب',
            'price.integer' => 'السعر يجب أن يكون رقماً صحيحاً',
            'price.min' => 'السعر يجب أن يكون 0 أو أكثر',
            'duration.required' => 'حقل المدة مطلوب',
            'duration.integer' => 'المدة يجب أن تكون رقماً صحيحاً',
            'duration.min' => 'المدة يجب أن تكون 15 دقيقة على الأقل',
            'duration.max' => 'المدة يجب ألا تتجاوز 480 دقيقة (8 ساعات)',
            'image.required' => 'حقل الصورة مطلوب',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'الصورة يجب أن تكون من نوع: jpeg, png, jpg',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
        ];
    }
}
