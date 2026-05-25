<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'subscriptions';

    protected $fillable = [
        'customer_id',
        'package_name', 
        'price',        
        'start_date',
        'end_date',
        'status'
    ];

    /**
     * Relasi ke model Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}