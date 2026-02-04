<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Governorate extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'name',
        'created_by',
    ];
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function cities()
    {
        return $this->hasMany(City::class);
    }
}
