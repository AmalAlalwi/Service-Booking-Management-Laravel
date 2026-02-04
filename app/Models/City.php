<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'name',
        'governorate_id',
        'created_by',
    ];
    
    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function areas()
    {
        return $this->hasMany(Area::class);
    }
}
