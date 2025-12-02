<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasteListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'quantity',
        'location',
        'description',
        'client_id',
    ];
}
