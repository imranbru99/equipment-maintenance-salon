<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceSalonRecord extends Model
{
    protected $table = 'b0719_record';

    protected $fillable = ['service_name', 'stylist_name', 'service_price', 'product_used', 'due_on', 'location_name'];

    protected $casts = ['service_price' => 'decimal:2', 'product_used' => 'boolean', 'due_on' => 'date'];
}
