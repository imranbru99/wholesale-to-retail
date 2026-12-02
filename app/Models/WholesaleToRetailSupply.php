<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleToRetailSupply extends Model
{
    protected $table = 'b0049_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'contact_name', 'contract_until', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
