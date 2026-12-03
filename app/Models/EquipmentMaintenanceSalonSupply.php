<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceSalonSupply extends Model
{
    protected $table = 'b0719_supply';

    protected $fillable = ['item_name', 'lead_days', 'min_order', 'contract_until', 'warehouse_name', 'supply_note'];

    protected $casts = ['contract_until' => 'date'];
}
