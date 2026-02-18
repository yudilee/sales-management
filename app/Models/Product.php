<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'sales_product';
    protected $primaryKey = 'productid';
    public $timestamps = false;

    // Verified: prodname
    protected $fillable = [
        'prodname',
        'productid',
        'discontd'
    ];

    // Accessors for view compatibility
    public function getNameAttribute()
    {
        return $this->prodname;
    }

    public function getCodeAttribute()
    {
        return $this->productid;
    }
    
    public function getPriceAttribute()
    {
        return 0; // Legacy price column unknown
    }

    public function getCategoryAttribute()
    {
        return '-'; // Legacy category column unknown
    }

    public function getIsActiveAttribute()
    {
        return $this->discontd == 0; // discontinued = 0 means active
    }
}
