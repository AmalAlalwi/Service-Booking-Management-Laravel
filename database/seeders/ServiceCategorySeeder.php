<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $categories = [
            ['name' => 'محاماة', 'slug' => 'law', 'description' => 'خدمات قانونية واستشارات محاماة متخصصة في جميع المجالات القانونية', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب', 'slug' => 'medical', 'description' => 'خدمات طبية شاملة واستشارات أطباء متخصصين في مختلف التخصصات', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تعليم', 'slug' => 'education', 'description' => 'خدمات تعليمية وتدريس خصوصي في جميع المواد والمراحل الدراسية', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عيادات', 'slug' => 'clinics', 'description' => 'عيادات طبية وتجميلية وتخصصية للعناية بالصحة والجمال', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صيدليات', 'slug' => 'pharmacies', 'description' => 'صيدليات توفر الأدوية والمستلزمات الطبية والاستشارات الدوائية', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صالونات تجميل', 'slug' => 'beauty-salons', 'description' => 'صالونات تجميل وعناية بالشعر والبشرة والأظافر وخدمات التجميل المتكاملة', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'مطاعم', 'slug' => 'restaurants', 'description' => 'مطاعم وتقديم خدمات الطعام والتنظيم للفعاليات والمناسبات', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تصوير', 'slug' => 'photography', 'description' => 'خدمات تصوير احترافي للمناسبات والفعاليات والأفراد والعائلات', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'دعاية', 'slug' => 'advertising', 'description' => 'خدمات دعاية وإعلان وتسويق وتصميم وهوية بصرية للشركات والأفراد', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('service_categories')->insert($categories);
    }
}