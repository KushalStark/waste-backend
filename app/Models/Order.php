<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = "orders";

    protected $fillable = [
        'vendor_id',
        'client_id',
        'listing_id',
        'status',
        'price',
    ];
}
