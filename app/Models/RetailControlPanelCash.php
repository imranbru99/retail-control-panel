<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailControlPanelCash extends Model
{
    protected $table = 'b0080_cash';

    protected $fillable = ['money_title', 'issued_on', 'method_name', 'money_state', 'currency_code', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'late_fee' => 'decimal:2'];
}
