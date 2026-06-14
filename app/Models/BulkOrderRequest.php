<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkOrderRequest extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'company',
        'product_type', 'quantity', 'design_details',
        'fabric_preference', 'delivery_timeline',
        'status', 'admin_notes',
    ];
}
