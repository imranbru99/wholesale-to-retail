<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleToRetailCash extends Model
{
    protected $table = 'b0049_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'tax_amount', 'money_state', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
