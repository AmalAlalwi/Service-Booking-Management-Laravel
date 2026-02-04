<?php

namespace App\Console\Commands;

use App\Models\Slot;
use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UpdateExpiredSlots extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slots:update-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update expired slots status to completed or unbooked';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to update expired slots...');

        $yesterday = Carbon::yesterday()->toDateString();
        
        // Get all available slots before today (yesterday and earlier)
        $expiredSlots = Slot::where('date', '<=', $yesterday)
            ->available()
            ->get();

        $updatedCount = 0;
        $completedCount = 0;
        $unbookedCount = 0;

        foreach ($expiredSlots as $slot) {
            DB::transaction(function () use ($slot, &$completedCount, &$unbookedCount) {
                // Check if this slot has any bookings
                $hasBookings = Booking::where('slot_id', $slot->id)->exists();

                if ($hasBookings) {
                    // If there are bookings, mark as completed
                    $slot->update(['status' => Slot::STATUS_COMPLETED]);
                    $completedCount++;
                    $this->line("Slot ID {$slot->id} ({$slot->date}) marked as completed");
                } else {
                    // If no bookings, mark as unbooked
                    $slot->update(['status' => Slot::STATUS_UNBOOKED]);
                    $unbookedCount++;
                    $this->line("Slot ID {$slot->id} ({$slot->date}) marked as unbooked");
                }
            });
            
            $updatedCount++;
        }

        $this->info("\nUpdate completed!");
        $this->info("Total slots processed: {$updatedCount}");
        $this->info("Slots marked as completed: {$completedCount}");
        $this->info("Slots marked as unbooked: {$unbookedCount}");

        return Command::SUCCESS;
    }
}
