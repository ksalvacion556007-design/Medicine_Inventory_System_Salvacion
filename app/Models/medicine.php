<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class medicine extends Model
{
    protected $fillable = [
        'med_name',
        'generic_name',
        'category',
        'quantity',
        'expiration_date',
        'price',
        'status'
    ];
}
