<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // allow mass assignment for these fields
    protected $fillable = ['name', 'quantity', 'price'];
}
