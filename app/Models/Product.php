<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Order;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'category_id'];

    function category()
    {
        return $this->belongsTo(Category::class);
    }

    function orders()
    {
        return $this->hasMany(Order::class);
    }
}
