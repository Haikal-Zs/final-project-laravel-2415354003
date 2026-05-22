<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'customer_id',
        'package_name',
        'price',
        'start_date',
        'end_date',
        'status'
    ];
}