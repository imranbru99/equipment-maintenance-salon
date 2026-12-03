<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceSalonDiary extends Model
{
    protected $table = 'b0719_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'next_step', 'diary_note', 'happened_on', 'closed_flag'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean'];
}
