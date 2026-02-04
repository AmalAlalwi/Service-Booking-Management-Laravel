<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovernorateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $governorates = [
            ['name' => 'دمشق', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ريف دمشق', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'حلب', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'حمص', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'حماة', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'اللاذقية', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'طرطوس', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'إدلب', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'دير الزور', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الرقة', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'الحسكة', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'درعا', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'السويداء', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'القنيطرة', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('governorates')->insert($governorates);
    }
}
