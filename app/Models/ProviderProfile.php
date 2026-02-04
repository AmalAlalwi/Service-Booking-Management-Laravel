<?php

namespace App\Models;

use App\Traits\HasProviderImage;
use Illuminate\Database\Eloquent\Model;

class ProviderProfile extends Model
{
    use HasProviderImage;
    protected $fillable = [
        'user_id',
        'service_id',
        'title',
        'description',
        'price',
        'duration',
        'image',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    
    public function slots()
    {
        return $this->hasMany(Slot::class);
    }
    
    public function bookings()
    {
        return $this->hasManyThrough(Booking::class, Slot::class, 'provider_profile_id', 'slot_id');
    }
}
