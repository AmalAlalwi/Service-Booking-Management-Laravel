<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get governorate IDs
        $governorates = DB::table('governorates')->pluck('id', 'name')->toArray();

        $cities = [
            // دمشق
            ['name' => 'دمشق', 'governorate_id' => $governorates['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            
            // ريف دمشق
            ['name' => 'دوما', 'governorate_id' => $governorates['ريف دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'جرمانا', 'governorate_id' => $governorates['ريف دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الزبداني', 'governorate_id' => $governorates['ريف دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'نبك', 'governorate_id' => $governorates['ريف دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'القطيفة', 'governorate_id' => $governorates['ريف دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'التل', 'governorate_id' => $governorates['ريف دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'يبرود', 'governorate_id' => $governorates['ريف دمشق'], 'created_at' => now(), 'updated_at' => now()],
            
            // حلب
            ['name' => 'حلب', 'governorate_id' => $governorates['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عفرين', 'governorate_id' => $governorates['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الباب', 'governorate_id' => $governorates['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'منبج', 'governorate_id' => $governorates['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الاعزاز', 'governorate_id' => $governorates['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'جرابلس', 'governorate_id' => $governorates['حلب'], 'created_at' => now(), 'updated_at' => now()],
            
            // حمص
            ['name' => 'حمص', 'governorate_id' => $governorates['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'القريتين', 'governorate_id' => $governorates['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الرستن', 'governorate_id' => $governorates['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدمر', 'governorate_id' => $governorates['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'محمرة', 'governorate_id' => $governorates['حمص'], 'created_at' => now(), 'updated_at' => now()],
            
            // حماة
            ['name' => 'حماة', 'governorate_id' => $governorates['حماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'سلمية', 'governorate_id' => $governorates['حماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'مصياف', 'governorate_id' => $governorates['حماة'], 'created_at' => now(), 'updated_at' => now()],
            
            // اللاذقية
            ['name' => 'اللاذقية', 'governorate_id' => $governorates['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'جبلة', 'governorate_id' => $governorates['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'بانياس', 'governorate_id' => $governorates['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طرطوس', 'governorate_id' => $governorates['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            
            // طرطوس
            ['name' => 'طرطوس', 'governorate_id' => $governorates['طرطوس'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صافيتا', 'governorate_id' => $governorates['طرطوس'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الدريكيش', 'governorate_id' => $governorates['طرطوس'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'بانياس', 'governorate_id' => $governorates['طرطوس'], 'created_at' => now(), 'updated_at' => now()],
            
            // إدلب
            ['name' => 'إدلب', 'governorate_id' => $governorates['إدلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'معرة النعمان', 'governorate_id' => $governorates['إدلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'جسر الشغور', 'governorate_id' => $governorates['إدلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'أريحا', 'governorate_id' => $governorates['إدلب'], 'created_at' => now(), 'updated_at' => now()],
            
            // دير الزور
            ['name' => 'دير الزور', 'governorate_id' => $governorates['دير الزور'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'البوكمال', 'governorate_id' => $governorates['دير الزور'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الميادين', 'governorate_id' => $governorates['دير الزور'], 'created_at' => now(), 'updated_at' => now()],
            
            // الرقة
            ['name' => 'الرقة', 'governorate_id' => $governorates['الرقة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تل أبيض', 'governorate_id' => $governorates['الرقة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الثورة', 'governorate_id' => $governorates['الرقة'], 'created_at' => now(), 'updated_at' => now()],
            
            // الحسكة
            ['name' => 'الحسكة', 'governorate_id' => $governorates['الحسكة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'القامشلي', 'governorate_id' => $governorates['الحسكة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'المالكية', 'governorate_id' => $governorates['الحسكة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'رأس العين', 'governorate_id' => $governorates['الحسكة'], 'created_at' => now(), 'updated_at' => now()],
            
            // درعا
            ['name' => 'درعا', 'governorate_id' => $governorates['درعا'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صنمين', 'governorate_id' => $governorates['درعا'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'نوى', 'governorate_id' => $governorates['درعا'], 'created_at' => now(), 'updated_at' => now()],
            
            // السويداء
            ['name' => 'السويداء', 'governorate_id' => $governorates['السويداء'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'شهبا', 'governorate_id' => $governorates['السويداء'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صلخد', 'governorate_id' => $governorates['السويداء'], 'created_at' => now(), 'updated_at' => now()],
            
            // القنيطرة
            ['name' => 'القنيطرة', 'governorate_id' => $governorates['القنيطرة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'فيق', 'governorate_id' => $governorates['القنيطرة'], 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('cities')->insert($cities);
    }
}
