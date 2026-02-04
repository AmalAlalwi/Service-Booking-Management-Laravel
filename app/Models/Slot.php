<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Slot extends Model
{
    use SoftDeletes;

    // Status constants
    const STATUS_AVAILABLE = 'A';    // متاح
    const STATUS_BOOKED = 'B';      // محجوز
    const STATUS_UNBOOKED = 'U';     // لم يتم حجزها
    const STATUS_COMPLETED = 'C';   // مكتملة

    protected $fillable = [
        'provider_profile_id',
        'start_time',
        'end_time',
        'date',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'date' => 'date',
    ];

    public function providerProfile()
    {
        return $this->belongsTo(ProviderProfile::class);
    }

    
    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function isAvailable()
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function isBooked()
    {
        return $this->status === self::STATUS_BOOKED;
    }

    public function isUnbooked()
    {
        return $this->status === self::STATUS_UNBOOKED;
    }

    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function getStatusTextAttribute()
    {
        return match($this->status) {
            self::STATUS_AVAILABLE => 'متاح',
            self::STATUS_BOOKED => 'محجوز',
            self::STATUS_UNBOOKED => 'لم يتم حجزها',
            self::STATUS_COMPLETED => 'مكتملة',
            default => 'غير معروف',
        };
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function scopeExpired($query)
    {
        return $query->where('date', '<', now()->toDateString());
    }
}
