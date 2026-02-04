<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Get category IDs
        $categories = DB::table('service_categories')->pluck('id', 'name')->toArray();

        $services = [
            // محاماة - Law Services
            ['name' => 'استشارات قانونية', 'description' => 'استشارات قانونية شاملة للأفراد والشركات', 'service_category_id' => $categories['محاماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'محاماة جنائية', 'description' => 'دفاع عن المتهمين في القضايا الجنائية', 'service_category_id' => $categories['محاماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'محاماة مدنية', 'description' => 'قضايا مدنية وشخصية وحقوق مدنية', 'service_category_id' => $categories['محاماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'محاماة تجارية', 'description' => 'قضايا تجارية وشركات وعقود تجارية', 'service_category_id' => $categories['محاماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'محاماة عائلية', 'description' => 'قضايا الأسرة والطلاق والنفقة وحضانة', 'service_category_id' => $categories['محاماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'محاماة عقارية', 'description' => 'قضايا العقارات والملكية والتسجيل', 'service_category_id' => $categories['محاماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'محاماة عمل', 'description' => 'قضايا العمال والتأمينات الاجتماعية', 'service_category_id' => $categories['محاماة'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تمثيل قضائي', 'description' => 'تمثيل العملاء أمام المحاكم والجهات القضائية', 'service_category_id' => $categories['محاماة'], 'created_at' => now(), 'updated_at' => now()],
            
            // طب - Medical Services
            ['name' => 'طب عام', 'description' => 'تشخيص وعلاج الأمراض الشائعة والمزمنة', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب قلب', 'description' => 'تشخيص وعلاج أمراض القلب والأوعية الدموية', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب أطفال', 'description' => 'رعاية صحية شاملة للأطفال والرضع', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب نساء وتوليد', 'description' => 'رعاية صحية للنساء ومتابعة الحمل والولادة', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب جلدية', 'description' => 'علاج الأمراض الجلدية والتجميلية', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب عيون', 'description' => 'فحص وعلاج أمراض العيون والبصر', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب أسنان', 'description' => 'رعاية صحية شاملة للأسنان والفم', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب نفسي', 'description' => 'علاج الاضطرابات النفسية والعقلية', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب عظام', 'description' => 'علاج أمراض العظام والمفاصل والعمود الفقري', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طب باطنية', 'description' => 'تشخيص وعلاج أمراض الجهاز الهضمي والباطني', 'service_category_id' => $categories['طب'], 'created_at' => now(), 'updated_at' => now()],
            
            // تعليم - Education Services
            ['name' => 'تدريس رياضيات', 'description' => 'تدريس الرياضيات لجميع المراحل الدراسية', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس فيزياء', 'description' => 'تدريس الفيزياء والعلوم الطبيعية', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس كيمياء', 'description' => 'تدريس الكيمياء والتجارب العلمية', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس لغة عربية', 'description' => 'تدريس اللغة العربية وآدابها', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس لغة إنجليزية', 'description' => 'تدريس اللغة الإنجليزية والمحادثة', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس لغة فرنسية', 'description' => 'تدريس اللغة الفرنسية وثقافتها', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس تاريخ', 'description' => 'تدريس التاريخ والحضارات', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس جغرافيا', 'description' => 'تدريس الجغرافيا والخرائط', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس علوم', 'description' => 'تدريس العلوم العامة والتجارب', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدريس حاسوب', 'description' => 'تدريس علوم الحاسوب والبرمجة', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'دروس خصوصية', 'description' => 'دروس خصوصية لجميع المواد والمراحل', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تحضير لامتحانات', 'description' => 'تحضير الطلاب للامتحانات الحكومية والجامعية', 'service_category_id' => $categories['تعليم'], 'created_at' => now(), 'updated_at' => now()],
            
            // عيادات - Clinics Services
            ['name' => 'عيادة عامة', 'description' => 'عيادة طبية عامة للتشخيص والعلاج', 'service_category_id' => $categories['عيادات'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عيادة أطفال', 'description' => 'عيادة متخصصة في طب الأطفال', 'service_category_id' => $categories['عيادات'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عيادة نساء', 'description' => 'عيادة متخصصة في طب النساء والتوليد', 'service_category_id' => $categories['عيادات'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عيادة جلدية', 'description' => 'عيادة متخصصة في الأمراض الجلدية', 'service_category_id' => $categories['عيادات'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عيادة عظام', 'description' => 'عيادة متخصصة في طب العظام', 'service_category_id' => $categories['عيادات'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عيادة قلب', 'description' => 'عيادة متخصصة في أمراض القلب', 'service_category_id' => $categories['عيادات'], 'created_at' => now(), 'updated_at' => now()],
            
            // صيدليات - Pharmacy Services
            ['name' => 'صيدلية عامة', 'description' => 'صيدلية توفر جميع الأدوية والمستلزمات الطبية', 'service_category_id' => $categories['صيدليات'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صيدلية متخصصة', 'description' => 'صيدلية متخصصة في الأدوية النادرة', 'service_category_id' => $categories['صيدليات'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'استشارة دوائية', 'description' => 'استشارات دوائية متخصصة', 'service_category_id' => $categories['صيدليات'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تحضير أدوية', 'description' => 'تحضير الأدوية والتركيبات الدوائية', 'service_category_id' => $categories['صيدليات'], 'created_at' => now(), 'updated_at' => now()],
            
            // صالونات تجميل - Beauty Salons Services
            ['name' => 'قص شعر', 'description' => 'قص شعر حديث وتصفيفات عصرية', 'service_category_id' => $categories['صالونات تجميل'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'صبغة شعر', 'description' => 'صبغات شعر احترافية وعصرية', 'service_category_id' => $categories['صالونات تجميل'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عناية بالبشرة', 'description' => 'علاجات وعمليات تجميل للبشرة', 'service_category_id' => $categories['صالونات تجميل'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'مكياج', 'description' => 'تطبيق مكياج احترافي للمناسبات', 'service_category_id' => $categories['صالونات تجميل'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'مانيكير وبديكور', 'description' => 'عناية بالأظافر وتزيينها', 'service_category_id' => $categories['صالونات تجميل'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تدليك', 'description' => 'جلسات تدليك واسترخاء', 'service_category_id' => $categories['صالونات تجميل'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'إزالة شعر', 'description' => 'إزالة الشعر بالشمع أو الليزر', 'service_category_id' => $categories['صالونات تجميل'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'عناية بالوجه', 'description' => 'علاجات تجميلية للوجه', 'service_category_id' => $categories['صالونات تجميل'], 'created_at' => now(), 'updated_at' => now()],
            
            // مطاعم - Restaurant Services
            ['name' => 'تنظيم حفلات', 'description' => 'تنظيم وتجهيز الحفلات والمناسبات', 'service_category_id' => $categories['مطاعم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تقديم طعام', 'description' => 'خدمات تقديم الطعام للفعاليات', 'service_category_id' => $categories['مطاعم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طاهٍ خاص', 'description' => 'طاهٍ خاص للمنازل والمناسبات', 'service_category_id' => $categories['مطاعم'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'استشارات غذائية', 'description' => 'استشارات في التغذية والحميات', 'service_category_id' => $categories['مطاعم'], 'created_at' => now(), 'updated_at' => now()],
            
            // تصوير - Photography Services
            ['name' => 'تصوير أفراد', 'description' => 'تصوير احترافي للأفراد والعائلات', 'service_category_id' => $categories['تصوير'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تصوير مناسبات', 'description' => 'تصوير حفلات الزفاف والمناسبات', 'service_category_id' => $categories['تصوير'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تصوير منتجات', 'description' => 'تصوير احترافي للمنتجات التجارية', 'service_category_id' => $categories['تصوير'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تصوير معماري', 'description' => 'تصوير المباني والتصميم المعماري', 'service_category_id' => $categories['تصوير'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'مونتاج فيديو', 'description' => 'مونتاج وتحرير الفيديوهات', 'service_category_id' => $categories['تصوير'], 'created_at' => now(), 'updated_at' => now()],
            
            // دعاية - Advertising Services
            ['name' => 'تصميم هوية بصرية', 'description' => 'تصميم شعارات وهوية بصرية للشركات', 'service_category_id' => $categories['دعاية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تصميم إعلانات', 'description' => 'تصميم إعلانات مطبوعة وإلكترونية', 'service_category_id' => $categories['دعاية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تسويق رقمي', 'description' => 'خدمات التسويق الرقمي ووسائل التواصل', 'service_category_id' => $categories['دعاية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'إدارة حملات إعلانية', 'description' => 'إدارة وتنفيذ الحملات الإعلانية', 'service_category_id' => $categories['دعاية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'كتابة محتوى', 'description' => 'كتابة محتوى تسويقي وإبداعي', 'service_category_id' => $categories['دعاية'], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'تصميم مواقع', 'description' => 'تصميم وتطوير المواقع الإلكترونية', 'service_category_id' => $categories['دعاية'], 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('services')->insert($services);
    }
}