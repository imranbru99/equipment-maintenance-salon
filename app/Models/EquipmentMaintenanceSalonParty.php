<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceSalonParty extends Model
{
    protected $table = 'b0719_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'quantity_count', 'approved_flag', 'renewal_on'];

    protected $casts = ['opened_on' => 'date', 'approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
