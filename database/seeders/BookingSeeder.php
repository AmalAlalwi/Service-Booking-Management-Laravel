<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Get available slots (status 'A')
        $availableSlots = DB::table('slots')
            ->where('status', 'A')
            ->where('date', '>=', now()->toDateString())
            ->limit(200) // Limit to 200 bookings
            ->get();

        // Get regular users
        $users = DB::table('users')
            ->where('role', 'U')
            ->where('is_active', true)
            ->pluck('id')
            ->toArray();

        if (empty($users) || $availableSlots->isEmpty()) {
            $this->command->info('No users or available slots found for booking');
            return;
        }

        $bookings = [];
        $processedSlots = [];

        foreach ($availableSlots as $slot) {
            // Skip if slot already processed
            if (in_array($slot->id, $processedSlots)) {
                continue;
            }

            // Randomly decide if this slot should be booked (40% chance)
            if (!$faker->boolean(40)) {
                continue;
            }

            // Select random user
            $userId = $faker->randomElement($users);

            // Random status distribution
            $status = $faker->randomElement([
                'pending', 'pending', 'pending', // 30% pending
                'confirmed', 'confirmed', 'confirmed', 'confirmed', // 40% confirmed
                'completed', 'completed', // 20% completed
                'cancelled' // 10% cancelled
            ]);

            $bookingDate = $faker->dateTimeBetween('-30 days', 'now');

            $bookings[] = [
                'user_id' => $userId,
                'slot_id' => $slot->id,
                'status' => $status,
                'notes' => $faker->optional(0.7)->sentence(10),
                'booked_at' => $bookingDate,
                'created_at' => $bookingDate,
                'updated_at' => $bookingDate,
            ];

            // Mark slot as processed and update its status
            $processedSlots[] = $slot->id;
            
            // Update slot status based on booking status
            if (in_array($status, ['pending', 'confirmed'])) {
                DB::table('slots')
                    ->where('id', $slot->id)
                    ->update(['status' => 'B']);
            }
        }

        // Insert bookings
        if (!empty($bookings)) {
            DB::table('bookings')->insert($bookings);
            $this->command->info('Created ' . count($bookings) . ' bookings');
        } else {
            $this->command->info('No bookings created');
        }

        // Create some historical bookings (completed/cancelled from past dates)
        $pastSlots = DB::table('slots')
            ->where('date', '<', now()->toDateString())
            ->where('status', 'A')
            ->limit(50)
            ->get();

        $historicalBookings = [];
        foreach ($pastSlots as $slot) {
            $userId = $faker->randomElement($users);
            $status = $faker->randomElement(['completed', 'cancelled']);
            $bookingDate = $faker->dateTimeBetween($slot->date, '7 days after ' . $slot->date);

            $historicalBookings[] = [
                'user_id' => $userId,
                'slot_id' => $slot->id,
                'status' => $status,
                'notes' => $faker->optional(0.5)->sentence(8),
                'booked_at' => $bookingDate,
                'created_at' => $bookingDate,
                'updated_at' => $bookingDate,
            ];

            // Update slot status
            DB::table('slots')
                ->where('id', $slot->id)
                ->update(['status' => 'B']);
        }

        if (!empty($historicalBookings)) {
            DB::table('bookings')->insert($historicalBookings);
            $this->command->info('Created ' . count($historicalBookings) . ' historical bookings');
        }
    }
}
