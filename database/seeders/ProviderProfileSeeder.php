<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class ProviderProfileSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Get service IDs and areas
        $services = DB::table('services')->pluck('id', 'name')->toArray();
        $areas = DB::table('areas')->pluck('id', 'name')->toArray();
        $areaIds = array_values($areas);

        // Create at least one provider for each service
        $providers = [];
        $providerIndex = 1;

        foreach ($services as $serviceName => $serviceId) {
            $providers[] = [
                'first_name' => $faker->firstName('ar_SA'),
                'last_name' => $faker->lastName('ar_SA'),
                'email' => "provider{$providerIndex}@example.com",
                'phone' => "09" . str_pad($providerIndex, 8, '0', STR_PAD_LEFT),
                'password' => Hash::make('password123'),
                'role' => 'P',
                'gender' => $faker->boolean(50) ? 1 : 0,
                'area_id' => $faker->randomElement($areaIds),
                'is_active' => true,
                'last_login_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $providerIndex++;
        }

        // Insert all providers
        DB::table('users')->insert($providers);

        // Get the inserted provider IDs
        $insertedProviders = DB::table('users')
            ->where('role', 'P')
            ->orderBy('id')
            ->pluck('id')
            ->toArray();

        // Create provider profiles linking each provider to a unique service
        $providerProfiles = [];
        $serviceIds = array_values($services);

        foreach ($insertedProviders as $index => $providerId) {
            $serviceId = $serviceIds[$index % count($serviceIds)];
            
            $providerProfiles[] = [
                'user_id' => $providerId,
                'service_id' => $serviceId,
                'title' => $faker->jobTitle('ar_SA'),
                'description' => $faker->sentence(10, true) . ' - ' . $faker->sentence(8, true),
                'price' => $faker->numberBetween(500, 5000),
                'duration' => $faker->numberBetween(30, 180),
                'image' => 'provider_' . ($index + 1) . '.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert provider profiles
        DB::table('provider_profiles')->insert($providerProfiles);

        $this->command->info('Created ' . count($providers) . ' providers, one for each service');
    }
}
