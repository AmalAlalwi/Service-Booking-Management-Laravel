<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'name',
        'description',
        'service_category_id',
        'created_by',
    ];
    
    public function serviceCategory()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }
    
    public function category()
    {
        return $this->serviceCategory();
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function providerProfiles()
    {
        return $this->hasMany(ProviderProfile::class);
    }
}
