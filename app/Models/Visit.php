<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $table = 'sales_visit';
    public $timestamps = false;
    protected $guarded = [];
}
