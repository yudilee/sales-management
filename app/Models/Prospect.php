<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prospect extends Model
{
    protected $table = 'sales_prospect';
    public $timestamps = false;
    protected $guarded = [];
}
