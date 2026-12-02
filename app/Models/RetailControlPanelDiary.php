<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailControlPanelDiary extends Model
{
    protected $table = 'b0080_diary';

    protected $fillable = ['entry_title', 'owner_name', 'follow_up_on', 'cost_impact', 'public_flag', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
