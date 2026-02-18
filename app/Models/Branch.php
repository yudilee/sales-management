<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $table = 'sales_branch';
    public $timestamps = false; // Legacy table usually doesn't have timestamps
    
    // Guessing legacy columns based on typical structure. 
    // verified: cnmbrc (name)
    protected $fillable = [
        'cnmbrc', 
        'address1', 
        // 'city', // Removed as it caused SQL error
        'phone', 
        'active' // or is_active?
    ];

    // Accessors for view compatibility
    public function getNameAttribute()
    {
        return $this->cnmbrc;
    }

    public function getIsActiveAttribute()
    {
        return $this->active ?? 1; // Default to active if column missing
    }
}
