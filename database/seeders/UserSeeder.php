<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $areaIds = DB::table('areas')->pluck('id')->toArray();

        // Admin user
        DB::table('users')->insert([
            'first_name' => 'أحمد',
            'last_name' => 'محمد',
            'email' => 'admin@booky.com',
            'phone' => '0111111111',
            'password' => Hash::make('123456789'),
            'role' => 'A',
            'gender' => 0,
            'area_id' => $faker->randomElement($areaIds),
            'is_active' => true,
            'last_login_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Sample provider users with Arabic names
        $providers = [
            ['first_name' => 'فاطمة', 'last_name' => 'أحمد', 'email' => 'fatima@provider.com', 'phone' => '0122222222', 'gender' => 1],
            ['first_name' => 'محمد', 'last_name' => 'علي', 'email' => 'mohammed@provider.com', 'phone' => '0133333333', 'gender' => 0],
            ['first_name' => 'نور', 'last_name' => 'حسن', 'email' => 'noor@provider.com', 'phone' => '0144444444', 'gender' => 1],
            ['first_name' => 'عمر', 'last_name' => 'خالد', 'email' => 'omar@provider.com', 'phone' => '0155555555', 'gender' => 0],
            ['first_name' => 'سارة', 'last_name' => 'سالم', 'email' => 'sara@provider.com', 'phone' => '0166666666', 'gender' => 1],
        ];

        foreach ($providers as $provider) {
            DB::table('users')->insert([
                'first_name' => $provider['first_name'],
                'last_name' => $provider['last_name'],
                'email' => $provider['email'],
                'phone' => $provider['phone'],
                'password' => Hash::make('123456789'),
                'role' => 'P',
                'gender' => $provider['gender'],
                'area_id' => $faker->randomElement($areaIds),
                'date_of_birth' => $faker->date('Y-m-d', '1990-01-01'),
                'is_active' => true,
                'last_login_at' => $faker->optional(0.8)->dateTimeThisYear(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Sample regular users with Arabic names
        $users = [
            ['first_name' => 'ليلى', 'last_name' => 'إبراهيم', 'email' => 'laila@user.com', 'phone' => '0177777777', 'gender' => 1],
            ['first_name' => 'ياسر', 'last_name' => 'أمين', 'email' => 'yasser@user.com', 'phone' => '0188888888', 'gender' => 0],
            ['first_name' => 'مريم', 'last_name' => 'باسل', 'email' => 'mariam@user.com', 'phone' => '0199999999', 'gender' => 1],
            ['first_name' => 'خالد', 'last_name' => 'رشيد', 'email' => 'khaled@user.com', 'phone' => '0200000000', 'gender' => 0],
            ['first_name' => 'هند', 'last_name' => 'فارس', 'email' => 'hend@user.com', 'phone' => '0211111111', 'gender' => 1],
            ['first_name' => 'باسل', 'last_name' => 'نادر', 'email' => 'basel@user.com', 'phone' => '0222222222', 'gender' => 0],
            ['first_name' => 'رنا', 'last_name' => 'سمير', 'email' => 'rana@user.com', 'phone' => '0233333333', 'gender' => 1],
            ['first_name' => 'أمير', 'last_name' => 'جمال', 'email' => 'amir@user.com', 'phone' => '0244444444', 'gender' => 0],
            ['first_name' => 'داليا', 'last_name' => 'كريم', 'email' => 'dalia@user.com', 'phone' => '0255555555', 'gender' => 1],
            ['first_name' => 'سامي', 'last_name' => 'فهد', 'email' => 'sami@user.com', 'phone' => '0266666666', 'gender' => 0],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert([
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
                'password' => Hash::make('123456789'),
                'role' => 'U',
                'gender' => $user['gender'],
                'area_id' => $faker->randomElement($areaIds),
                'date_of_birth' => $faker->date('Y-m-d', '2000-01-01'),
                'is_active' => true,
                'last_login_at' => $faker->optional(0.8)->dateTimeThisYear(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}