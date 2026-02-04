<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get city IDs
        $cities = DB::table('cities')->pluck('id', 'name')->toArray();

        $areas = [
            // دمشق
            ['name' => 'القصاع', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'باب توما', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشاغور', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الميدان', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الصالحية', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'أبو رمانة', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'المزرعة', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'كفر سوسة', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'المهاجرين', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'برزة', 'city_id' => $cities['دمشق'], 'created_at' => now(), 'updated_at' => now()],
            
            // دوما
            ['name' => 'وسط دوما', 'city_id' => $cities['دوما'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'حارة دوما', 'city_id' => $cities['دوما'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الغربية', 'city_id' => $cities['دوما'], 'created_at' => now(), 'updated_at' => now()],
            
            // جرمانا
            ['name' => 'وسط جرمانا', 'city_id' => $cities['جرمانا'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشارع الشرقي', 'city_id' => $cities['جرمانا'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشارع الغربي', 'city_id' => $cities['جرمانا'], 'created_at' => now(), 'updated_at' => now()],
            
            // حلب
            ['name' => 'السليمانية', 'city_id' => $cities['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الأشرفية', 'city_id' => $cities['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الجميلية', 'city_id' => $cities['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'السيد علي', 'city_id' => $cities['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'باب النيرب', 'city_id' => $cities['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشيخ مقصود', 'city_id' => $cities['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الأكراد', 'city_id' => $cities['حلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'القصيلة', 'city_id' => $cities['حلب'], 'created_at' => now(), 'updated_at' => now()],
            
            // حمص
            ['name' => 'القصور', 'city_id' => $cities['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الإنشالات', 'city_id' => $cities['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'باب السباع', 'city_id' => $cities['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الدبلان', 'city_id' => $cities['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الزهراء', 'city_id' => $cities['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'العروبة', 'city_id' => $cities['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'النزهة', 'city_id' => $cities['حمص'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'القدسي', 'city_id' => $cities['حمص'], 'created_at' => now(), 'updated_at' => now()],
            
            // حماة
            ['name' => 'الشمالية', 'city_id' => $cities['حماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الجنوبية', 'city_id' => $cities['حماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الداخلية', 'city_id' => $cities['حماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'البارودية', 'city_id' => $cities['حماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الحاضر', 'city_id' => $cities['حماة'], 'created_at' => now(), 'updated_at' => now()],
            
            // اللاذقية
            ['name' => 'وسط المدينة', 'city_id' => $cities['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الرمل الشمالي', 'city_id' => $cities['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الرمل الجنوبي', 'city_id' => $cities['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'بيت ياشوط', 'city_id' => $cities['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صلاح الدين', 'city_id' => $cities['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشابعة', 'city_id' => $cities['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الجامعة', 'city_id' => $cities['اللاذقية'], 'created_at' => now(), 'updated_at' => now()],
            
            // طرطوس
            ['name' => 'وسط طرطوس', 'city_id' => $cities['طرطوس'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الكرامة', 'city_id' => $cities['طرطوس'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الباسل', 'city_id' => $cities['طرطوس'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشاطئ', 'city_id' => $cities['طرطوس'], 'created_at' => now(), 'updated_at' => now()],
            
            // إدلب
            ['name' => 'وسط إدلب', 'city_id' => $cities['إدلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشمالية', 'city_id' => $cities['إدلب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشرقية', 'city_id' => $cities['إدلب'], 'created_at' => now(), 'updated_at' => now()],
            
            // دير الزور
            ['name' => 'وسط دير الزور', 'city_id' => $cities['دير الزور'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الغربية', 'city_id' => $cities['دير الزور'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشرقية', 'city_id' => $cities['دير الزور'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الكورنيش', 'city_id' => $cities['دير الزور'], 'created_at' => now(), 'updated_at' => now()],
            
            // الرقة
            ['name' => 'وسط الرقة', 'city_id' => $cities['الرقة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشمالية', 'city_id' => $cities['الرقة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الجنوبية', 'city_id' => $cities['الرقة'], 'created_at' => now(), 'updated_at' => now()],
            
            // الحسكة
            ['name' => 'وسط الحسكة', 'city_id' => $cities['الحسكة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الأشرفية', 'city_id' => $cities['الحسكة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الغويران', 'city_id' => $cities['الحسكة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'السلام', 'city_id' => $cities['الحسكة'], 'created_at' => now(), 'updated_at' => now()],
            
            // درعا
            ['name' => 'وسط درعا', 'city_id' => $cities['درعا'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الغربية', 'city_id' => $cities['درعا'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشرقية', 'city_id' => $cities['درعا'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'المنشية', 'city_id' => $cities['درعا'], 'created_at' => now(), 'updated_at' => now()],
            
            // السويداء
            ['name' => 'وسط السويداء', 'city_id' => $cities['السويداء'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشرقية', 'city_id' => $cities['السويداء'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الغربية', 'city_id' => $cities['السويداء'], 'created_at' => now(), 'updated_at' => now()],
            
            // القنيطرة
            ['name' => 'وسط القنيطرة', 'city_id' => $cities['القنيطرة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الشمالية', 'city_id' => $cities['القنيطرة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الجنوبية', 'city_id' => $cities['القنيطرة'], 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('areas')->insert($areas);
    }
}
