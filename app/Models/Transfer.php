<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $table = 'sales_transfer';
    public $timestamps = false;
    protected $guarded = [];
}
