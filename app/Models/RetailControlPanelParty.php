<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailControlPanelParty extends Model
{
    protected $table = 'b0080_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'opted_in', 'contact_name', 'renewal_on'];

    protected $casts = ['opted_in' => 'boolean', 'renewal_on' => 'date'];
}
