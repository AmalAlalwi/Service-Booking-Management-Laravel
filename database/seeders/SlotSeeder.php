<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class SlotSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Get provider profiles
        $providerProfiles = DB::table('provider_profiles')->pluck('id', 'title')->toArray();

        // Create slots for the next 30 days
        $slots = [];
        $startDate = now()->copy()->startOfDay();
        $endDate = now()->copy()->addDays(30);

        // Define time slots
        $timeSlots = [
            'morning' => ['08:00', '09:00', '10:00', '11:00'],
            'afternoon' => ['12:00', '13:00', '14:00', '15:00', '16:00'],
            'evening' => ['17:00', '18:00', '19:00', '20:00']
        ];

        foreach ($providerProfiles as $profileTitle => $profileId) {
            $currentDate = $startDate->copy();
            $slotCount = 0;
            $maxSlotsPerProvider = 10;
            
            while ($currentDate->lte($endDate) && $slotCount < $maxSlotsPerProvider) {
                // Skip weekends for some providers (30% chance)
                if ($faker->boolean(30) && in_array($currentDate->dayOfWeek, [5, 6])) { // Friday, Saturday
                    $currentDate->addDay();
                    continue;
                }

                // Randomly choose time period
                $timePeriod = $faker->randomElement(['morning', 'afternoon', 'evening']);
                $availableTimes = $timeSlots[$timePeriod];
                
                // Create 1-3 slots per day
                $slotsPerDay = $faker->numberBetween(1, min(3, $maxSlotsPerProvider - $slotCount));
                
                for ($i = 0; $i < $slotsPerDay && $slotCount < $maxSlotsPerProvider; $i++) {
                    $startTime = $faker->randomElement($availableTimes);
                    $endTime = date('H:i', strtotime($startTime) + $faker->numberBetween(30, 120) * 60);
                    
                    $slots[] = [
                        'provider_profile_id' => $profileId,
                        'date' => $currentDate->toDateString(),
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'status' => $faker->randomElement(['A', 'A', 'A', 'B']), // 75% available, 25% booked
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    
                    $slotCount++;
                }

                $currentDate->addDay();
            }
        }

        // Insert all slots in batches
        DB::table('slots')->insert($slots);

        $this->command->info('Created ' . count($slots) . ' slots with maximum 10 slots per provider');
    }
}
