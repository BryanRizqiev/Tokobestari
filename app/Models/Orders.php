<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['order_number', 'sku', 'qty', 'price'])]
class Orders extends Model
{
    
}
