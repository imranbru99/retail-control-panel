<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailControlPanelRecord extends Model
{
    protected $table = 'b0080_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'owner_name', 'opened_on', 'external_ref'];

    protected $casts = ['opened_on' => 'date'];
}
